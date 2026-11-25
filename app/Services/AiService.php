<?php

namespace App\Services;

use App\Models\ChatLog;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class AiService
{
    protected array $faq = [
        'standby vs portable' => 'A standby generator sits permanently outside your home, starts automatically during outages via an automatic transfer switch, and can power whole-home or selected circuits. Portable units need manual setup and typically cannot run an entire house safely. Bastion specializes in permanent standby systems.',
        'how long timeline' => 'Most residential standby installs take 1–3 days on site after permits, gas/electric coordination, and equipment delivery. Load calculations and utility notifications usually add 1–3 weeks before install day in the Columbus metro.',
        'cost price estimate' => 'Bastion projects typically range from $8,500–$18,000 for air-cooled whole-home standby packages and $18,000–$45,000+ for larger liquid-cooled systems. Pricing depends on kW size, fuel type (natural gas or LP), transfer switch, trenching, and panel upgrades.',
        'fuel natural gas propane' => 'Natural gas is preferred when a meter can support the BTU load—quiet, continuous fuel with no tank fills. Liquid propane works well for rural properties; we size tanks for multi-day outages and coordinate with your LP provider.',
        'warranty' => 'Bastion includes a 2-year workmanship warranty on installation. Manufacturer warranties on Generac, Kohler, and similar units typically run 5–10 years depending on model and registered maintenance.',
        'process steps' => 'Our process: 1) Load calculation & site survey, 2) Permit & utility coordination, 3) Pad / gas / conduit prep, 4) Generator set & transfer switch, 5) Commissioning & homeowner training, 6) Maintenance plan enrollment.',
        'permits hoa' => 'We prepare electrical and mechanical permits for Franklin County and common Columbus-area jurisdictions. HOA aesthetic screens and setback rules are checked before we pour the pad.',
        'contact book' => 'Call or text Bastion Standby Power at (614) 555-0188, email hello@bastionstandby.com, or use the contact form. Serving Columbus, Dublin, Westerville, Hilliard, Grove City, and Central Ohio communities.',
        'admin login' => 'Staff access the ERP at /admin. Contact your manager if you need credentials reset—never share passwords in chat.',
        'inventory parts' => 'We stock transfer switches, flexible gas connectors, concrete pad kits, battery chargers, oil filters, and spark plugs. Low-stock SKUs appear on the Inventory screen in admin.',
        'maintenance service' => 'Annual or bi-annual service includes oil/filter changes, battery tests, exercise cycle verification, and transfer switch inspection. Enrollment keeps manufacturer warranties valid.',
        'transfer switch' => 'An automatic transfer switch (ATS) senses utility loss, starts the generator, and safely isolates the home from the grid. We size ATS amperage to your main panel or a managed subpanel.',
    ];

    public function chat(string $question, ?string $sessionId = null): array
    {
        $answer = null;
        $source = 'faq';

        if ($key = config('services.openai.key')) {
            try {
                $answer = $this->callOpenAi($question, $key);
                $source = 'openai';
            } catch (\Throwable) {
                $answer = null;
            }
        }

        if (! $answer && ($gemini = config('services.gemini.key'))) {
            try {
                $answer = $this->callGemini($question, $gemini);
                $source = 'gemini';
            } catch (\Throwable) {
                $answer = null;
            }
        }

        if (! $answer) {
            $answer = $this->faqAnswer($question);
            $source = 'faq';
        }

        ChatLog::query()->create([
            'session_id' => $sessionId,
            'question' => $question,
            'answer' => $answer,
            'source' => $source,
        ]);

        return ['answer' => $answer, 'source' => $source];
    }

    public function generate(string $type, string $prompt): string
    {
        $system = match ($type) {
            'blog' => 'Write an SEO blog post for Bastion Standby Power about standby generator installation. Use clear headings and practical tips.',
            'description' => 'Write a compelling service description for Bastion Standby Power.',
            'suggestion' => 'Suggest operational automations for a US standby generator installer SME ERP.',
            'troubleshoot' => 'Help a Bastion admin troubleshoot a generator installation operations issue.',
            default => 'You are a helpful assistant for Bastion Standby Power.',
        };

        if ($key = config('services.openai.key')) {
            try {
                return $this->callOpenAi($prompt, $key, $system);
            } catch (\Throwable) {
                // fall through
            }
        }

        return $this->demoGenerate($type, $prompt);
    }

    protected function faqAnswer(string $question): string
    {
        $q = Str::lower($question);
        $best = null;
        $bestScore = 0;

        foreach ($this->faq as $keys => $answer) {
            $score = 0;
            foreach (explode(' ', $keys) as $word) {
                if (str_contains($q, $word)) {
                    $score++;
                }
            }
            if ($score > $bestScore) {
                $bestScore = $score;
                $best = $answer;
            }
        }

        return $best ?? 'Thanks for reaching out to Bastion Standby Power! We install whole-home standby generators across Central Ohio. Call (614) 555-0188 or leave details on our contact form for a free load calculation and site survey.';
    }

    protected function demoGenerate(string $type, string $prompt): string
    {
        return match ($type) {
            'blog' => "# Standby Generator Guide for {$prompt}\n\nCentral Ohio homeowners face ice storms, summer storms, and grid strain that make whole-home standby power a practical investment. At Bastion Standby Power we size kW loads honestly, coordinate gas and electrical permits, and commission systems so your lights, HVAC, and fridge stay online when the neighborhood goes dark.\n\nKey takeaways: start with a load calculation, choose natural gas when the meter supports it, plan ATS placement with HOA rules in mind, and enroll in annual maintenance.",
            'description' => "Bastion Standby Power installs automatic standby generators with code-ready transfer switches, gas piping, and homeowner commissioning across the Columbus metro. Ideal for families who want seamless backup without dragging cords or fueling portables mid-outage. Prompt focus: {$prompt}",
            'suggestion' => "Automation ideas for Bastion ERP:\n1. Auto-create site-survey appointments when a contact form mentions 'generator' or 'outage'.\n2. Low-stock alerts when ATS units or oil filters drop below reorder points.\n3. Invoice drafts generated when a job moves to 'completed'.\n4. WhatsApp follow-up 48 hours after load-calc consults.\n5. AI draft blog posts from completed install photo tags.\nContext: {$prompt}",
            'troubleshoot' => "Troubleshooting guide for: {$prompt}\n\n1. Confirm the job status and assigned lead tech in Jobs.\n2. Check appointment conflicts on the calendar (survey vs install vs gas meter upgrade).\n3. Verify invoice payment status before scheduling final commissioning.\n4. Review inventory for the ATS/generator SKU reserved on that job.\n5. If AI chat is offline, FAQ fallback still answers common standby generator questions.",
            default => "Bastion demo response for: {$prompt}",
        };
    }

    protected function callOpenAi(string $prompt, string $key, ?string $system = null): string
    {
        $system ??= 'You are the helpful AI for Bastion Standby Power, a US standby generator installer in Columbus, OH. Be concise and practical.';

        $response = Http::withToken($key)
            ->timeout(30)
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => config('services.openai.model', 'gpt-4o-mini'),
                'messages' => [
                    ['role' => 'system', 'content' => $system],
                    ['role' => 'user', 'content' => $prompt],
                ],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'choices.0.message.content', '');
    }

    protected function callGemini(string $prompt, string $key): string
    {
        $model = config('services.gemini.model', 'gemini-1.5-flash');
        $response = Http::timeout(30)
            ->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$key}", [
                'contents' => [[
                    'parts' => [[
                        'text' => "You are Bastion Standby Power AI. Answer helpfully about standby generator installation.\n\nUser: {$prompt}",
                    ]],
                ]],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'candidates.0.content.parts.0.text', '');
    }
}
