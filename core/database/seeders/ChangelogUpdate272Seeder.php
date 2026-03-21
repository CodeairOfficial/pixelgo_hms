<?php

namespace Database\Seeders;

use App\Models\Changelog;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class ChangelogUpdate272Seeder extends Seeder
{
    public function run()
    {
        $data = [
            'title' => 'System Update v2.7.2 - Rich Text & Improvements',
            'summary' => 'Major update introducing Rich Text Editor for changelogs, nested lists, tables, and enhanced UI.',
            'content' => '<p>This update brings a significant upgrade to the Changelog Management System, enabling rich text formatting, nested lists, code blocks, and more.</p>',
            'type' => 'minor',
            'status' => 'published',
            'release_date' => Carbon::now(),
            'is_critical' => 0,
            'show_popup' => 1,
            'features_added' => '<ul>
<li><strong>Rich Text Editor Integration:</strong> Added TinyMCE editor to all changelog fields (Added, Fixed, Improved, Technical, Business).</li>
<li><strong>Nested Lists:</strong> Support for parent and child bullet points.
<ul>
<li>Indentation supported via toolbar buttons.</li>
<li>Multiple levels of nesting.</li>
</ul>
</li>
<li><strong>Table Support:</strong> Ability to insert and design tables within changelog entries.</li>
<li><strong>Code Formatting:</strong> New code block support for technical details.</li>
<li><strong>Text Effects:</strong> Added horizontal lines, text colors, and background colors.</li>
</ul>',
            'features_fixed' => '<ul>
<li><strong>Editor Visibility:</strong> Fixed issue where TinyMCE was not loading for all fields.</li>
<li><strong>Icon Injection:</strong> Prevented automatic icon injection for rich text entries to preserve custom formatting.</li>
<li><strong>Backward Compatibility:</strong> Ensured old JSON-based changelogs still display correctly alongside new HTML-based ones.</li>
<li><strong>Vendor Payment:</strong> Fixed subscription plan selection and upgrade flow, ensuring correct plan activation.</li>
<li><strong>Add Features:</strong> Fixed "View not found" error during feature purchase via Razorpay.</li>
</ul>',
            'features_improved' => '<ul>
<li><strong>User Interface:</strong> Improved layout for changelog creation and editing.</li>
<li><strong>Popup Viewer:</strong> Enhanced "What\'s New" popup to support rich HTML content.</li>
<li><strong>Documentation:</strong> Updated system documentation to reflect v2.7.2 changes.</li>
</ul>',
            'technical_details' => '<p>Updated <code>Changelog</code> model to cast fields as strings instead of arrays. Modified Blade views to handle both JSON (legacy) and HTML (new) data formats.</p>',
            'impact_details' => '<p>Admins and Owners can now create more detailed and visually appealing changelogs. No impact on existing booking workflows.</p>'
        ];

        Changelog::updateOrCreate(
            ['version' => '2.7.2'],
            $data
        );
        
        $this->command->info('Changelog 2.7.2 updated/created successfully.');
    }
}
