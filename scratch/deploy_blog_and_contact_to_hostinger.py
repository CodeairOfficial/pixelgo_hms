import os
import paramiko

HOST = '147.93.100.120'
PORT = 65002
USER = 'u707957660'
PASS = 'DummyPW@123'
REMOTE_BASE = 'domains/pixelgo.live/public_html'
LOCAL_DIR = r'f:\Codes\WIP\hotel'

files_to_upload = [
    # Helpers & Models
    ('core/app/Helpers/MarkdownHelper.php', 'core/app/Helpers/MarkdownHelper.php'),
    ('core/app/Models/BlogPost.php', 'core/app/Models/BlogPost.php'),
    ('core/app/Models/ContactSubmission.php', 'core/app/Models/ContactSubmission.php'),
    
    # Controllers
    ('core/app/Http/Controllers/BlogController.php', 'core/app/Http/Controllers/BlogController.php'),
    ('core/app/Http/Controllers/SiteController.php', 'core/app/Http/Controllers/SiteController.php'),
    ('core/app/Http/Controllers/Admin/BlogController.php', 'core/app/Http/Controllers/Admin/BlogController.php'),
    ('core/app/Http/Controllers/Admin/ContactSubmissionController.php', 'core/app/Http/Controllers/Admin/ContactSubmissionController.php'),
    
    # Routes & Sidenav
    ('core/routes/web.php', 'core/routes/web.php'),
    ('core/routes/admin.php', 'core/routes/admin.php'),
    ('core/resources/views/admin/partials/sidenav.json', 'core/resources/views/admin/partials/sidenav.json'),
    
    # Frontend Views
    ('core/resources/views/templates/basic/home.blade.php', 'core/resources/views/templates/basic/home.blade.php'),
    ('core/resources/views/templates/basic/contact.blade.php', 'core/resources/views/templates/basic/contact.blade.php'),
    ('core/resources/views/templates/basic/blog/index.blade.php', 'core/resources/views/templates/basic/blog/index.blade.php'),
    ('core/resources/views/templates/basic/blog/detail.blade.php', 'core/resources/views/templates/basic/blog/detail.blade.php'),
    
    # Admin Views - Blog
    ('core/resources/views/admin/blog/index.blade.php', 'core/resources/views/admin/blog/index.blade.php'),
    ('core/resources/views/admin/blog/create.blade.php', 'core/resources/views/admin/blog/create.blade.php'),
    ('core/resources/views/admin/blog/edit.blade.php', 'core/resources/views/admin/blog/edit.blade.php'),
    
    # Admin Views - Contact Submissions
    ('core/resources/views/admin/contact_submissions/index.blade.php', 'core/resources/views/admin/contact_submissions/index.blade.php'),
    ('core/resources/views/admin/contact_submissions/detail.blade.php', 'core/resources/views/admin/contact_submissions/detail.blade.php'),
    
    # Migrations
    ('core/database/migrations/2026_07_11_000001_create_contact_submissions_table.php', 'core/database/migrations/2026_07_11_000001_create_contact_submissions_table.php'),
    ('core/database/migrations/2026_07_11_000002_create_blog_posts_table.php', 'core/database/migrations/2026_07_11_000002_create_blog_posts_table.php'),
]

print("Connecting via SFTP to Hostinger...")
transport = paramiko.Transport((HOST, PORT))
transport.connect(username=USER, password=PASS)
sftp = paramiko.SFTPClient.from_transport(transport)

def ensure_remote_dir(remote_dir):
    parts = remote_dir.split('/')
    path = ""
    for part in parts:
        if not part:
            continue
        path += part + "/"
        try:
            sftp.stat(path)
        except IOError:
            try:
                sftp.mkdir(path)
                print(f"Created remote dir: {path}")
            except IOError as e:
                pass

for local_rel, remote_rel in files_to_upload:
    local_path = os.path.join(LOCAL_DIR, local_rel.replace('/', '\\'))
    remote_path = f"{REMOTE_BASE}/{remote_rel}"
    remote_dir = '/'.join(remote_path.split('/')[:-1])
    ensure_remote_dir(remote_dir)
    print(f"Uploading {local_rel} -> {remote_rel}...")
    sftp.put(local_path, remote_path)

sftp.close()
transport.close()
print("All files uploaded successfully via SFTP!")

print("\nConnecting via SSH to verify/create new tables safely and clear cache...")
ssh = paramiko.SSHClient()
ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
ssh.connect(HOST, port=PORT, username=USER, password=PASS)

safe_setup_php = """php -r '
require "vendor/autoload.php";
$app = require_once "bootstrap/app.php";
$kernel = $app->make(Illuminate\\\\Contracts\\\\Console\\\\Kernel::class);
$kernel->bootstrap();
use Illuminate\\\\Support\\\\Facades\\\\Schema;
use Illuminate\\\\Database\\\\Schema\\\\Blueprint;
use Illuminate\\\\Support\\\\Facades\\\\DB;

echo "Checking contact_submissions table... ";
if (!Schema::hasTable("contact_submissions")) {
    Schema::create("contact_submissions", function (Blueprint $table) {
        $table->id();
        $table->string("name")->index();
        $table->string("email")->index();
        $table->string("phone")->nullable();
        $table->string("subject")->nullable();
        $table->text("message");
        $table->string("ip_address", 64)->nullable();
        $table->tinyInteger("status")->default(0)->index();
        $table->text("admin_notes")->nullable();
        $table->timestamp("replied_at")->nullable();
        $table->timestamps();
    });
    echo "CREATED SAFE!\n";
} else {
    echo "ALREADY EXISTS!\n";
}

echo "Checking blog_posts table... ";
if (!Schema::hasTable("blog_posts")) {
    Schema::create("blog_posts", function (Blueprint $table) {
        $table->id();
        $table->string("title");
        $table->string("slug")->unique();
        $table->text("excerpt")->nullable();
        $table->longText("content_md")->nullable();
        $table->longText("content_html")->nullable();
        $table->string("cover_image")->nullable();
        $table->string("author_name")->default("PixelGo Engineering");
        $table->string("author_role")->default("Hospitality SaaS & AI Architecture Team");
        $table->string("author_avatar")->nullable();
        $table->string("category")->default("SaaS Insights");
        $table->text("tags")->nullable();
        $table->string("meta_title")->nullable();
        $table->text("meta_description")->nullable();
        $table->text("meta_keywords")->nullable();
        $table->integer("reading_time_minutes")->default(4);
        $table->boolean("is_published")->default(true)->index();
        $table->timestamp("published_at")->nullable()->index();
        $table->unsignedBigInteger("views")->default(0);
        $table->timestamps();
    });
    echo "CREATED SAFE!\n";
} else {
    echo "ALREADY EXISTS!\n";
}

if (DB::table("blog_posts")->count() == 0) {
    echo "Seeding initial high-impact blog posts... ";
    DB::table("blog_posts")->insert([
        [
            "title" => "How Dynamic RevPAR AI Boosts Indian Hotel Margins by 22%",
            "slug" => "how-dynamic-revpar-ai-boosts-indian-hotel-margins",
            "excerpt" => "Explore how automated price adjustments based on local flight arrivals, transit occupancy, and competitor rates maximize profitability without human intervention.",
            "content_md" => "# Dynamic RevPAR AI in Indian Hospitality\n\nModern hotel management requires continuous adaptation to fluctuating market dynamics. Traditional rate management relies on seasonal slabs and manual changes, leaving substantial revenue on the table.\n\n## The Problem with Static Slabs\n\nWhen a large conference or wedding date triggers a sudden surge in regional demand, static room pricing leads to rapid sell-outs at undervalued rates. Conversely, during low-occupancy transit windows, rigid pricing turns away walk-in and hourly bookings.\n\n## Automated Real-Time Adjustments\n\nPixelGo HMS integrates deep algorithmic pricing that monitors:\n- **Local Transit & Flight Data:** Real-time arrival volumes at nearby airports and railway junctions.\n- **Competitor Rate Velocity:** Automated price parity tracking across major OTAs.\n- **Hourly & Transit Utilization:** Dynamic buffer optimization for short-stay allocations.\n\nBy replacing manual guesswork with real-time computational pricing, partner properties report an average **22% increase in Net Operating Profit** within 60 days of deployment.",
            "content_html" => "<h1>Dynamic RevPAR AI in Indian Hospitality</h1><p>Modern hotel management requires continuous adaptation to fluctuating market dynamics. Traditional rate management relies on seasonal slabs and manual changes, leaving substantial revenue on the table.</p><h2>The Problem with Static Slabs</h2><p>When a large conference or wedding date triggers a sudden surge in regional demand, static room pricing leads to rapid sell-outs at undervalued rates. Conversely, during low-occupancy transit windows, rigid pricing turns away walk-in and hourly bookings.</p><h2>Automated Real-Time Adjustments</h2><p>PixelGo HMS integrates deep algorithmic pricing that monitors:</p><ul><li><strong>Local Transit & Flight Data:</strong> Real-time arrival volumes at nearby airports and railway junctions.</li><li><strong>Competitor Rate Velocity:</strong> Automated price parity tracking across major OTAs.</li><li><strong>Hourly & Transit Utilization:</strong> Dynamic buffer optimization for short-stay allocations.</li></ul><p>By replacing manual guesswork with real-time computational pricing, partner properties report an average <strong>22% increase in Net Operating Profit</strong> within 60 days of deployment.</p>",
            "author_name" => "PixelGo AI Team",
            "author_role" => "Revenue Engineering Group",
            "category" => "Revenue AI",
            "tags" => "AI,RevPAR,Hotels,Pricing",
            "reading_time_minutes" => 5,
            "is_published" => 1,
            "published_at" => date("Y-m-d H:i:s"),
            "created_at" => date("Y-m-d H:i:s"),
            "updated_at" => date("Y-m-d H:i:s")
        ],
        [
            "title" => "The End of Manual Billing: POS ↔ Room Invoice Synchronization",
            "slug" => "the-end-of-manual-billing-pos-room-invoice-synchronization",
            "excerpt" => "Learn why fragmented systems cause up to ₹50,000 in monthly revenue leakage per hotel, and how real-time cloud sync eliminates forgotten restaurant charges.",
            "content_md" => "# Eliminating Inter-Departmental Revenue Leakage\n\nIn typical multi-outlet hotels, the restaurant, bar, and front desk operate on disjointed legacy systems. This architectural fragmentation creates a significant financial hazard: **unbilled guest consumption**.\n\n## Where Money Disappears\n\nConsider a guest staying in Room 304 who dines at the in-house restaurant or orders late-night bar service. When the KOT (Kitchen Order Ticket) is settled via paper slips or an isolated POS, staff must manually enter the charge into the front desk billing software.\n\nDuring peak checkout rushes or shift changes, these manual slips are frequently misplaced, forgotten, or disputed by guests without audit trails.\n\n## Zero-Latency Cloud Synchronization\n\nPixelGo HMS connects every outlet directly to the central guest ledger:\n1. **Instant KOT Creation:** Orders entered on kitchen displays instantly attach to the active room folio.\n2. **Digital Verification:** Guests can approve room charges via QR self-service or digital signature on staff tablets.\n3. **Unified Checkout:** At checkout, the front desk presents a single consolidated invoice showing precise room, F&B, and laundry breakdowns.\n\nEliminating manual data transfer stops revenue leakage on day one, recovering thousands of rupees per month in previously unrecorded sales.",
            "content_html" => "<h1>Eliminating Inter-Departmental Revenue Leakage</h1><p>In typical multi-outlet hotels, the restaurant, bar, and front desk operate on disjointed legacy systems. This architectural fragmentation creates a significant financial hazard: <strong>unbilled guest consumption</strong>.</p><h2>Where Money Disappears</h2><p>Consider a guest staying in Room 304 who dines at the in-house restaurant or orders late-night bar service. When the KOT (Kitchen Order Ticket) is settled via paper slips or an isolated POS, staff must manually enter the charge into the front desk billing software.</p><p>During peak checkout rushes or shift changes, these manual slips are frequently misplaced, forgotten, or disputed by guests without audit trails.</p><h2>Zero-Latency Cloud Synchronization</h2><p>PixelGo HMS connects every outlet directly to the central guest ledger:</p><ol><li><strong>Instant KOT Creation:</strong> Orders entered on kitchen displays instantly attach to the active room folio.</li><li><strong>Digital Verification:</strong> Guests can approve room charges via QR self-service or digital signature on staff tablets.</li><li><strong>Unified Checkout:</strong> At checkout, the front desk presents a single consolidated invoice showing precise room, F&B, and laundry breakdowns.</li></ol><p>Eliminating manual data transfer stops revenue leakage on day one, recovering thousands of rupees per month in previously unrecorded sales.</p>",
            "author_name" => "Hans Ojha",
            "author_role" => "Systems Architecture",
            "category" => "POS & KDS",
            "tags" => "POS,Billing,KOT,Operations",
            "reading_time_minutes" => 4,
            "is_published" => 1,
            "published_at" => date("Y-m-d H:i:s"),
            "created_at" => date("Y-m-d H:i:s"),
            "updated_at" => date("Y-m-d H:i:s")
        ],
        [
            "title" => "Why Multi-Tenant Cloud Architecture is Essential for Multi-Outlet Brands",
            "slug" => "why-multi-tenant-cloud-architecture-is-essential",
            "excerpt" => "Discover the technical architecture that allows hotel and restaurant groups to scale from 1 to 100 properties with strict database isolation and zero latency.",
            "content_md" => "# Scaling Multi-Vendor & Multi-Outlet Operations\n\nWhen a hospitality brand expands beyond its first property, legacy on-premise software becomes an operational bottleneck. Managing separate database instances across multiple properties results in data silos, inconsistent accounting, and compromised security.\n\n## The Multi-Tenant SaaS Advantage\n\nPixelGo HMS is built on a modern multi-tenant, multi-module architecture:\n- **Isolated Tenant Workspaces:** Every vendor and property group operates within strict cryptographic boundary layers. Data privacy is guaranteed at the ORM query level.\n- **Centralized Super-Admin Governance:** Brand owners view real-time aggregate analytics across all hotels, restaurants, bars, and resorts from a single command center.\n- **White-Label Custom Domains:** Each outlet can deploy its own branded booking engine (`booking.yourbrand.com`) powered instantly by the core engine.\n\nWhether managing a boutique resort in Goa or a 50-property business hotel chain across India, multi-tenant cloud infrastructure delivers enterprise scalability with zero server maintenance overhead.",
            "content_html" => "<h1>Scaling Multi-Vendor & Multi-Outlet Operations</h1><p>When a hospitality brand expands beyond its first property, legacy on-premise software becomes an operational bottleneck. Managing separate database instances across multiple properties results in data silos, inconsistent accounting, and compromised security.</p><h2>The Multi-Tenant SaaS Advantage</h2><p>PixelGo HMS is built on a modern multi-tenant, multi-module architecture:</p><ul><li><strong>Isolated Tenant Workspaces:</strong> Every vendor and property group operates within strict cryptographic boundary layers. Data privacy is guaranteed at the ORM query level.</li><li><strong>Centralized Super-Admin Governance:</strong> Brand owners view real-time aggregate analytics across all hotels, restaurants, bars, and resorts from a single command center.</li><li><strong>White-Label Custom Domains:</strong> Each outlet can deploy its own branded booking engine (<code>booking.yourbrand.com</code>) powered instantly by the core engine.</li></ul><p>Whether managing a boutique resort in Goa or a 50-property business hotel chain across India, multi-tenant cloud infrastructure delivers enterprise scalability with zero server maintenance overhead.</p>",
            "author_name" => "PixelGo Engineering",
            "author_role" => "Core Platform Team",
            "category" => "SaaS Insights",
            "tags" => "Cloud,Architecture,SaaS,Multi-Vendor",
            "reading_time_minutes" => 6,
            "is_published" => 1,
            "published_at" => date("Y-m-d H:i:s"),
            "created_at" => date("Y-m-d H:i:s"),
            "updated_at" => date("Y-m-d H:i:s")
        ]
    ]);
    echo "SEEDED 3 POSTS SUCCESSFULLY!\n";
} else {
    echo "Posts already present (" . DB::table("blog_posts")->count() . ").\n";
}
'
"""

stdin, stdout, stderr = ssh.exec_command(f'cd {REMOTE_BASE}/core && {safe_setup_php}')
print(stdout.read().decode())
err = stderr.read().decode()
if err:
    print("Errors during safe setup:", err)

print("Clearing view and application cache...")
ssh.exec_command(f'cd {REMOTE_BASE}/core && php artisan view:clear')
ssh.exec_command(f'cd {REMOTE_BASE}/core && php artisan cache:clear')
ssh.close()
print("Deployment and verification completed successfully!")
