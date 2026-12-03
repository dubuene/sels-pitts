<?php

// Featured articles shown above the exhibition grid.
// Facts were checked against the linked sources in November 2026; third-party
// sources sometimes disagree on dates and specs, and the wording reflects that.
return [
    [
        'title' => 'Leonardo.ai Keeps Adding Models, but Getting Your Work Back Out Is Harder',
        'topic' => 'Graphical',
        'paras' => [
            'Leonardo.ai has changed a lot from the Stable Diffusion front end many people first used. It now works as a hub that puts several outside image models behind one account, and the headline additions are Google\'s Nano Banana family. Leonardo lists the original Nano Banana (built on Google\'s Gemini 2.5 Flash Image), Nano Banana Pro, Nano Banana 2 (built on Gemini 3.1 Flash Image) and, most recently, Nano Banana 2.1.',
            'The original Nano Banana is mostly an editing model. You can remove a distracting object with a plain-text instruction, or bring in new details from a reference image, without redrawing the whole picture. Nano Banana Pro is aimed at images that contain accurate text and real-world information.',
            'Nano Banana 2.1 is the one built for consistency. Leonardo says it accepts up to 14 image references plus one video reference in a single generation, offers 10 aspect ratios, outputs up to 4K, and is also available through the Leonardo API. Nano Banana 2 takes up to 6 image references. In practice that means you can keep the same character, product or outfit across a run of images, which is the problem that makes AI art hard to use for a brand or a story. One third-party guide dates the 2.1 launch to early October 2026; we could not confirm the date on Leonardo\'s own pages.',
            'The drawback is getting your work back out. Leonardo\'s help center describes downloading images one at a time and does not document a one-click export of an entire library. The help center also says only paid subscribers can delete more than one image or video at a time. Free accounts generate 150 tokens a day and, according to pricing summaries, free-plan images are public, so a library is easy to build up and awkward to move. Browser extensions that bulk-save images exist, but they are unofficial, and you should check Leonardo\'s terms before relying on one.',
            'If you use Leonardo for client work, the practical advice is to download finished images as you go instead of treating the library as a backup, and to confirm the current limits on Leonardo\'s pricing and help pages before you commit to a paid plan.',
        ],
        'sources' => [
            ['Nano Banana 2.1 on Leonardo.Ai', 'https://leonardo.ai/news/nano-banana-2-1-now-on-leonardo'],
            ['Nano Banana on Leonardo.Ai', 'https://leonardo.ai/news/nano-banana-gemini-2-5-flash-image'],
            ['Leonardo.Ai help center FAQ', 'https://intercom.help/leonardo-ai/en/articles/7051613-frequently-asked-questions'],
            ['Leonardo.Ai pricing', 'https://leonardo.ai/pricing/'],
        ],
    ],
    [
        'title' => 'Midjourney V8 Is Faster and Sharper, and It Now Makes Video',
        'topic' => 'Graphical',
        'paras' => [
            'Midjourney\'s V8 image model launched in alpha on March 17, 2026. Reviews describe it as roughly five times faster than V7, with native 2K output, better prompt following and better text in images. Point releases followed: V8.1 in April and V8.2, which one guide reports as the current default.',
            'Midjourney\'s first video model arrived in April. Sources disagree on the details: some describe clips of up to 10 seconds, others 5-second clips that can be extended. Reports agree that video is web-only, limited to higher subscription tiers and silent, and that reviewers rank it behind dedicated video tools.',
        ],
        'sources' => [
            ['Midjourney v8 Explained', 'https://beginnersinai.org/midjourney-v8-explained/'],
            ['Midjourney V8 Alpha (Startup Fortune)', 'https://startupfortune.com/midjourneys-v8-alpha-signals-the-platform-is-quietly-entering-a-new-era-of-image-and-video-generation/'],
            ['What changed in Midjourney V8.2', 'https://www.versely.studio/blog/midjourney-v8-2-default'],
        ],
    ],
    [
        'title' => 'DeepSeek V4: Open Weights, a Million Tokens of Context',
        'topic' => 'Coding',
        'paras' => [
            'DeepSeek released V4 on April 24, 2026, in two sizes. V4-Pro has 1.6 trillion total parameters (49 billion active) and V4-Flash about 284 billion. Both default to a 1-million-token context window and are released under the MIT license, so developers can download and run the weights.',
            'Pro left preview and reached general availability on August 13. Flash was replaced by V4.1-Flash on September 10, which adds vision. Pricing has changed several times, including peak and off-peak rates from mid-August, and published figures disagree, so check DeepSeek\'s own pricing page before budgeting.',
        ],
        'sources' => [
            ['DeepSeek V4 (DataCamp)', 'https://www.datacamp.com/blog/deepseek-v4'],
            ['DeepSeek V4 guide (Codersera)', 'https://codersera.com/blog/deepseek-v4-complete-guide-2026/'],
            ['DeepSeek pricing 2026 (CloudZero)', 'https://www.cloudzero.com/blog/deepseek-pricing/'],
        ],
    ],
    [
        'title' => 'Claude Fable 5.2 Targets Long-Running Agent Work',
        'topic' => 'General / Multimodal',
        'paras' => [
            'Anthropic released Claude Fable 5.2 on November 9, 2026, describing it as built for demanding reasoning and long-horizon agentic work. Its release notes say the new models generate output up to 30 percent faster than Fable 5.1 and Mythos 5.1, and fast mode is available in the Messages API.',
            'Mythos 5.2 offers the same capabilities, but only to organizations verified through Anthropic\'s programs such as the Cyber Verification Program. Claude Duet, a research preview that runs on a virtual machine and flags things that need attention, is open only to waitlisted Pro, Max and Ultra users in the United States, and it still asks for approval before important actions.',
        ],
        'sources' => [
            ['Claude Platform release notes', 'https://platform.claude.com/docs/en/release-notes/overview'],
            ['Claude timeline (GitHub)', 'https://github.com/jqueryscript/anthropic-claude-timeline'],
            ['Claude in November 2026 (Medium)', 'https://medium.com/@nevadayorkie/claude-ai-in-november-2026-fable-5-2-claude-duet-why-more-users-need-claude-pro-bfabae89cefb'],
        ],
    ],
    [
        'title' => 'Gemini 4 Arrives as a Family of Four Models',
        'topic' => 'General / Multimodal',
        'paras' => [
            'Google\'s Gemini 4 generation rolled out in a rush this autumn: Argon in October, then Carbon (the strongest reasoner, listed as generally available November 10), Hydrogen (aimed at everyday coding and agent work) and Neon, which arrived November 18 and sits between Hydrogen and Carbon with a 1-million-token window. Sources differ by a day or so on some launch dates.',
            'The previous generation, Gemini 3, launched November 18, 2025. One report says a November app update brings Gemini 4 to the Gemini app and extends it to Android Go phones with 2 GB or more of RAM; that comes from a single source and should be confirmed.',
        ],
        'sources' => [
            ['Gemini models 2026 (TecAdmin)', 'https://tecadmin.net/models/gemini/'],
            ['New Google AI models, Oct-Nov 2026 (DEV)', 'https://dev.to/yardphantom/new-google-ai-models-oct-nov-2026-guide-2ie2'],
            ['Gemini (language model) on Wikipedia', 'https://en.wikipedia.org/wiki/Gemini_(language_model)'],
        ],
    ],
];
