<?php

/*
|--------------------------------------------------------------------------
| Platform landing pages
|--------------------------------------------------------------------------
|
| One entry per /{key}-folders page, rendered by pages/platform.blade.php.
| Each page needs its own copy so search engines don't treat them as
| duplicates. Keep claims about the host platforms' built-in features
| general, since those products change often.
|
*/

return [

    'chatgpt' => [
        'name' => 'ChatGPT',
        'host' => 'chatgpt.com',
        'title' => 'ChatGPT Folders: Organize ChatGPT Chats',
        'meta_description' => 'Add folders to ChatGPT: sort chats into nested, color-coded folders in the sidebar, save prompts you reuse, and find old conversations fast. Free extension.',
        'h1' => 'ChatGPT folders, right in your sidebar',
        'intro' => 'ChatGPT lists your conversations by date, so last month’s research ends up buried under today’s quick questions. Softtools AI Folders adds a folder tree above your ChatGPT chat list, so you can group conversations by project, client, or topic and open them in one click.',
        'image' => [
            'src' => '/images/product/extension-manager.png',
            'width' => 1156,
            'height' => 949,
            'alt' => 'Softtools AI Folders manager window with unassigned chats and nested folders',
        ],
        'benefits' => [
            [
                'icon' => 'folder-tree',
                'title' => 'Group chats by project',
                'text' => 'Create folders and sub-folders with color dots for clients, courses, or side projects. Drag a conversation in and it stays filed until you move it.',
            ],
            [
                'icon' => 'layers',
                'title' => 'Works alongside ChatGPT Projects',
                'text' => 'Softtools AI Folders doesn’t replace or change ChatGPT’s own features, including Projects. It adds a lightweight folder layer on top of your chat history, and removing a chat from a folder never deletes it from ChatGPT.',
            ],
            [
                'icon' => 'message-square-text',
                'title' => 'Reuse your best prompts',
                'text' => 'Harvest the prompts you’ve already written in ChatGPT, save them to your library, and search your chats for everywhere you used a saved prompt.',
            ],
            [
                'icon' => 'search',
                'title' => 'Find old chats fast',
                'text' => 'Filter folders and chats by title from the panel, or run ChatGPT’s own search for any filed chat straight from its menu.',
            ],
        ],
        'steps' => [
            [
                'title' => 'Install Softtools AI Folders',
                'text' => 'Add the free extension from the Chrome Web Store or Edge Add-ons. It also runs on Brave and other Chromium browsers.',
            ],
            [
                'title' => 'Open chatgpt.com',
                'text' => 'The Softtools AI Folders panel appears above your ChatGPT chat list. Click the folder icon to create your first folder.',
            ],
            [
                'title' => 'File your chats',
                'text' => 'Use + on a folder to pick unassigned chats, or drag conversations in. Open the floating panel when you want more room.',
            ],
        ],
        'faqs' => [
            [
                'question' => 'How do I create folders in ChatGPT?',
                'answer' => 'Install Softtools AI Folders, open ChatGPT, and click the New folder icon in the Softtools AI Folders panel above your chat list. Name the folder, then add chats with the + button or by dragging them in.',
            ],
            [
                'question' => 'Does Softtools AI Folders change or delete my ChatGPT chats?',
                'answer' => 'No. Folders are an organizing layer stored in your browser. Removing a chat from a folder only removes it from that folder; the conversation stays in your ChatGPT history.',
            ],
            [
                'question' => 'Can I use Softtools AI Folders together with ChatGPT Projects?',
                'answer' => 'Yes. Softtools AI Folders works alongside ChatGPT’s own features. You can keep using Projects where you need shared files and instructions, and use folders to organize the rest of your chat history.',
            ],
            [
                'question' => 'Is Softtools AI Folders free for ChatGPT?',
                'answer' => 'Yes. The Free plan includes up to 3 folders, 1 sub-folder, 25 chats in folders, and 5 saved prompts. Pro removes those limits for $6.99 a month, $49 a year, or $79 once.',
            ],
        ],
    ],

    'claude' => [
        'name' => 'Claude',
        'host' => 'claude.ai',
        'title' => 'Claude Folders: Organize Claude Chats',
        'meta_description' => 'Organize Claude conversations into nested folders inside the Claude sidebar. Save and reuse prompts, search chat titles, and back up your folders. Free extension.',
        'h1' => 'Folders for Claude, inside the sidebar you already use',
        'intro' => 'Long Claude sessions for coding, writing, and research pile up quickly in your recent chats. Softtools AI Folders puts a folder tree right in the Claude sidebar, so every conversation has a place and you can get back to it without scrolling.',
        'image' => [
            'src' => '/images/product/floating-panel.png',
            'width' => 1330,
            'height' => 713,
            'alt' => 'Softtools AI Folders floating folders panel opened from the Claude sidebar',
        ],
        'benefits' => [
            [
                'icon' => 'folder-tree',
                'title' => 'Nested folders for deep work',
                'text' => 'Organize by codebase, manuscript, or research topic with sub-folders and color dots. Reorder folders by hand, or auto-sort A–Z or by most recent.',
            ],
            [
                'icon' => 'layers',
                'title' => 'A complement to Claude Projects',
                'text' => 'Claude Projects are useful for shared knowledge and instructions. Softtools AI Folders is a lighter way to file every other conversation, and it never moves or edits your chats.',
            ],
            [
                'icon' => 'picture-in-picture-2',
                'title' => 'Float the panel for more room',
                'text' => 'Pop the folder tree into a movable, resizable floating window when the Claude sidebar feels narrow, with the same drag-and-drop tools.',
            ],
            [
                'icon' => 'hard-drive-download',
                'title' => 'Back up your structure',
                'text' => 'Export your Claude folders, chats, and preferences to a file and import them on another computer. Merge with existing folders or replace them.',
            ],
        ],
        'steps' => [
            [
                'title' => 'Install Softtools AI Folders',
                'text' => 'Add the free extension from the Chrome Web Store or Edge Add-ons. No account or signup is needed.',
            ],
            [
                'title' => 'Open claude.ai',
                'text' => 'Softtools AI Folders loads at the top of the Claude sidebar. Create a folder with the folder icon, and double-click any folder name to rename it.',
            ],
            [
                'title' => 'Drag, drop, and organize',
                'text' => 'Drag chats into folders, or open Organize folders & chats to rearrange your whole tree in one view.',
            ],
        ],
        'faqs' => [
            [
                'question' => 'How do I organize Claude chats into folders?',
                'answer' => 'Install Softtools AI Folders and open claude.ai. Create a folder from the Softtools AI Folders panel in the sidebar, then drag chats into it or use the + button on the folder to pick from your unassigned chats.',
            ],
            [
                'question' => 'How is this different from Claude Projects?',
                'answer' => 'Projects are Claude’s built-in workspaces with their own knowledge and instructions. Softtools AI Folders is a browser extension that adds folders to your chat list, so you can organize any conversation without setting up a project.',
            ],
            [
                'question' => 'Where are my Claude folders stored?',
                'answer' => 'In your browser’s local storage, not on SoftTools servers, and your chat content is never uploaded. Use Export backup in Settings to keep a copy or move it to another computer.',
            ],
            [
                'question' => 'Can I move my Claude folders to ChatGPT or Gemini?',
                'answer' => 'No. Each AI platform keeps its own folders. Backups restore on the same platform only, for example Claude to Claude on a new laptop.',
            ],
        ],
    ],

    'gemini' => [
        'name' => 'Gemini',
        'host' => 'gemini.google.com',
        'title' => 'Gemini Folders: Organize Google Gemini Chats',
        'meta_description' => 'Add folders to Google Gemini. Organize Gemini chats into nested folders in the sidebar, open any chat in a new tab, and keep each Google account organized. Free.',
        'h1' => 'Gemini folders for every chat you want to keep',
        'intro' => 'Gemini keeps a running list of recent chats, which makes older conversations hard to find again. Softtools AI Folders adds folders to the Gemini sidebar, so you can group chats by topic and jump back into them in seconds.',
        'image' => [
            'src' => '/images/product/open-chat-new-tab.png',
            'width' => 814,
            'height' => 670,
            'alt' => 'Softtools AI Folders floating panel in Google Gemini with nested folders and open-in-new-tab buttons',
        ],
        'benefits' => [
            [
                'icon' => 'folder',
                'title' => 'Folders in the Gemini sidebar',
                'text' => 'Create folders and sub-folders directly above your Gemini chat list, with color dots and chat counts so you can see what’s inside at a glance.',
            ],
            [
                'icon' => 'external-link',
                'title' => 'Open chats in new tabs',
                'text' => 'Open any filed chat in a new browser tab from the floating panel, and compare several Gemini conversations side by side without losing your place.',
            ],
            [
                'icon' => 'users',
                'title' => 'Separate folders per account',
                'text' => 'If you switch between Google accounts in Gemini, Softtools AI Folders keeps each account’s folders separate, so work and personal chats don’t mix.',
            ],
            [
                'icon' => 'sun-moon',
                'title' => 'Matches Gemini’s look',
                'text' => 'The Default theme follows Gemini’s light or dark mode, or you can force Light or Dark in Settings.',
            ],
        ],
        'steps' => [
            [
                'title' => 'Install Softtools AI Folders',
                'text' => 'Add the free extension from the Chrome Web Store or Edge Add-ons in one click.',
            ],
            [
                'title' => 'Open gemini.google.com',
                'text' => 'The Softtools AI Folders panel appears in the Gemini sidebar. Create a folder and give it a name.',
            ],
            [
                'title' => 'Add your chats',
                'text' => 'Use + on a folder to add unassigned chats, drag them into place, or pin the extension to your toolbar for a wider manager view.',
            ],
        ],
        'faqs' => [
            [
                'question' => 'How do I add folders to Gemini?',
                'answer' => 'Install the Softtools AI Folders extension, open gemini.google.com, and use the New folder icon in the Softtools AI Folders panel in the sidebar. Then add chats with the + button or by dragging and dropping.',
            ],
            [
                'question' => 'Does Softtools AI Folders work with multiple Google accounts?',
                'answer' => 'Yes. Folders are tied to the Gemini account you’re signed in to, so each account keeps its own structure.',
            ],
            [
                'question' => 'Can I search my Gemini chats?',
                'answer' => 'Softtools AI Folders filters folders and chats by title, and a chat’s menu can run Gemini’s own search with that chat’s title. Full-text search across chat contents isn’t available yet.',
            ],
            [
                'question' => 'Does Softtools AI Folders upload my Gemini chats?',
                'answer' => 'No. Folders and chats are stored in your browser. Your Gemini chat content, prompts, and account email are not sent to SoftTools; only Pro license activation (license key and device ID) reaches our servers.',
            ],
        ],
    ],

];
