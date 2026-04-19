<!-- Changelog Popup Modal -->
<div class="modal fade" id="changelogPopup" tabindex="-1" aria-labelledby="changelogPopupLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg--primary" style="background-color: #007bff !important;">
                <h5 class="modal-title text-white" id="changelogPopupLabel" style="color: #ffffff !important;">
                    <i class="las la-rocket text-white" style="color: #ffffff !important;"></i> @lang('What\'s New in') <span id="popupVersion" class="text-white fw-bold" style="color: #ffffff !important;"></span>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close" style="filter: invert(1) grayscale(100%) brightness(200%);"></button>
            </div>
            <div class="modal-body" id="changelogPopupBody">
                <!-- Content will be loaded dynamically -->
                <div class="text-center py-4">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">@lang('Loading...')</span>
                    </div>
                    <p class="mt-2 text-muted">@lang('Loading latest updates...')</p>
                </div>
            </div>
            <div class="modal-footer d-flex justify-content-between bg-light">
                <div class="d-flex align-items-center gap-3">
                    <small class="text-muted">
                        <i class="las la-info-circle"></i> 
                        @lang('This popup shows only for new updates')
                    </small>
                    <button type="button" class="btn btn-sm btn-outline--danger" id="hideChangelogPopup">
                        <i class="fas fa-eye-slash"></i> @lang("Don't show again")
                    </button>
                </div>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn--secondary" data-bs-dismiss="modal">
                        @lang('Close')
                    </button>
                    <a href="#" id="viewAllChangelogs" class="btn btn--primary">
                        <i class="las la-list"></i> @lang('View All Changelogs')
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Changelog Popup Styles -->
<style>
    #changelogPopup .modal-content {
        border: none;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        border-radius: 12px;
        overflow: hidden;
    }
    
    #changelogPopup .modal-header {
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        padding: 1.5rem;
    }

    #changelogPopup .modal-title {
        font-size: 1.25rem;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    #changelogPopup .modal-footer {
        border-top: 1px solid #e9ecef;
        padding: 1rem 1.5rem;
    }
    
    .changelog-item {
        border-left: 4px solid #007bff;
        background: #fff;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }
    
    .changelog-item.major {
        border-left-color: #28a745;
    }
    
    .changelog-item.minor {
        border-left-color: #007bff;
    }
    
    .changelog-item.patch {
        border-left-color: #ffc107;
    }
    
    .changelog-item.security {
        border-left-color: #dc3545;
    }
    
    .changelog-item.critical {
        background: #fff5f5;
        border-left-color: #dc3545;
        border-left-width: 6px;
    }
    
    .feature-list {
        padding-left: 1.2rem;
        margin-bottom: 1rem;
    }
    
    .feature-list li {
        margin-bottom: 0.5rem;
        position: relative;
    }
    
    /* List icons based on type */
    .feature-list.added li::marker {
        content: "✨ ";
        color: #28a745;
    }
    
    .feature-list.fixed li::marker {
        content: "🐛 ";
        color: #dc3545;
    }
    
    .feature-list.improved li::marker {
        content: "⚡ ";
        color: #007bff;
    }
    
    .feature-list.security li::marker {
        content: "🔒 ";
        color: #dc3545;
    }
</style>

<!-- Changelog Popup JavaScript -->
@push('script')
<script>
    'use strict';

    (function($) {
        class ChangelogPopup {
            constructor() {
                this.modal = new bootstrap.Modal(document.getElementById('changelogPopup'));
                this.isAdmin = {{ auth()->guard('admin')->check() ? 'true' : 'false' }};
                this.isOwner = {{ auth()->guard('owner')->check() ? 'true' : 'false' }};
                this.isReseller = {{ auth()->guard('reseller')->check() ? 'true' : 'false' }};
                
                if (this.isAdmin) {
                    this.baseUrl = '{{ route("admin.changelog.unviewed") }}';
                    this.markViewedUrl = '{{ route("admin.changelog.mark-viewed") }}';
                    this.allChangelogsUrl = '{{ route("admin.changelog.index") }}';
                    this.hidePopupUrl = '';
                } else if (this.isReseller) {
                    this.baseUrl = '{{ route("reseller.changelog.unviewed") }}';
                    this.markViewedUrl = '{{ route("reseller.changelog.mark-viewed") }}';
                    this.allChangelogsUrl = '{{ route("reseller.changelog.index") }}';
                    this.hidePopupUrl = '{{ route("reseller.changelog.hide-popup") }}';
                } else {
                    this.baseUrl = '{{ route("owner.changelog.unviewed") }}';
                    this.markViewedUrl = '{{ route("owner.changelog.mark-viewed") }}';
                    this.allChangelogsUrl = '{{ route("owner.changelog.index") }}';
                    this.hidePopupUrl = '{{ route("owner.changelog.hide-popup") }}';
                }
                
                this.init();
            }

            init() {
                this.setupEventListeners();
                this.checkForUnviewedChangelogs();
            }

            setupEventListeners() {
                // Set up view all changelogs button
                const viewAllBtn = document.getElementById('viewAllChangelogs');
                if(viewAllBtn) viewAllBtn.href = this.allChangelogsUrl;
                
                // Mark as viewed when modal is closed
                document.getElementById('changelogPopup').addEventListener('hidden.bs.modal', () => {
                    this.markPopupAsViewed();
                });

                // Handle "Don't show again" button click
                const hideBtn = document.getElementById('hideChangelogPopup');
                if (hideBtn) {
                    hideBtn.addEventListener('click', () => {
                        this.disableFuturePopups();
                        this.modal.hide();
                    });
                }
            }

            async disableFuturePopups() {
                try {
                    // Call the API to update user preference
                    if (this.hidePopupUrl) {
                        const response = await fetch(this.hidePopupUrl, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'X-Requested-With': 'XMLHttpRequest',
                                'Accept': 'application/json'
                            }
                        });
                        
                        if (response.ok) {
                            const data = await response.json();
                            if (data.success) {
                                // Also set local storage as fallback
                                localStorage.setItem('hide_changelog_popup', 'true');
                            }
                        }
                    } else {
                        // For admin or if route not defined
                         localStorage.setItem('hide_changelog_popup', 'true');
                    }
                } catch (e) {
                    console.error('Error disabling changelog popup:', e);
                }
            }

            async checkForUnviewedChangelogs() {
                if (!this.isAdmin && !this.isOwner) return;

                // Check local storage preference first
                if (localStorage.getItem('hide_changelog_popup') === 'true') {
                    return;
                }

                @if(auth()->guard('admin')->check() && auth()->guard('admin')->user()->hide_changelog_popup)
                    return;
                @endif
                @if(auth()->guard('owner')->check() && auth()->guard('owner')->user()->hide_changelog_popup)
                    return;
                @endif
                @if(auth()->guard('reseller')->check() && auth()->guard('reseller')->user()->hide_changelog_popup)
                    return;
                @endif

                try {
                    const response = await fetch(this.baseUrl, {
                        method: 'GET',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        }
                    });

                    if (response.ok) {
                        const data = await response.json();
                        
                        if (data.success && data.changelogs && data.changelogs.length > 0) {
                            this.showPopup(data.changelogs);
                        }
                    }
                } catch (error) {
                    console.error('Error checking for unviewed changelogs:', error);
                }
            }

            showPopup(changelogs) {
                this.currentChangelogs = changelogs;
                const latestChangelog = changelogs[0];
                document.getElementById('popupVersion').textContent = latestChangelog.version;
                
                // Generate popup content
                const content = this.generatePopupContent(latestChangelog);
                document.getElementById('changelogPopupBody').innerHTML = content;
                
                // Show the modal
                this.modal.show();
            }

            generatePopupContent(changelog) {
                let content = '';
                
                const isJson = (str) => {
                    try {
                        const o = JSON.parse(str);
                        if (o && typeof o === "object") {
                            return o;
                        }
                    } catch (e) { }
                    return false;
                };

                const renderSection = (title, icon, colorClass, data, typeClass) => {
                    if (!data) return '';
                    let html = `<h6 class="${colorClass} fw-bold mb-2 mt-3"><i class="${icon}"></i> ${title}</h6>`;
                    
                    const parsed = isJson(data);
                    if (parsed && Array.isArray(parsed)) {
                        // Old JSON format - Render with icons
                        html += `<div class="feature-list ${typeClass}"><ul>`;
                        parsed.forEach(item => {
                            html += `<li>${item}</li>`;
                        });
                        html += `</ul></div>`;
                    } else {
                        // New HTML format - Render as is (no extra icons)
                        html += `<div class="rich-text-content">${data}</div>`;
                    }
                    return html;
                };

                if (changelog.features_added) {
                    content += renderSection('@lang("New Features")', 'las la-plus-circle', 'text-success', changelog.features_added, 'added');
                }
                
                if (changelog.features_improved) {
                    content += renderSection('@lang("Improvements")', 'las la-bolt', 'text-primary', changelog.features_improved, 'improved');
                }
                
                if (changelog.features_fixed) {
                    content += renderSection('@lang("Bug Fixes")', 'las la-bug', 'text-danger', changelog.features_fixed, 'fixed');
                }

                if (changelog.content) {
                     content += '<div class="mt-4 border-top pt-3 changelog-content shadow-sm p-3 bg-white rounded">' + changelog.content + '</div>';
                } 
                
                if (!content && !changelog.summary) {
                     content = '<div class="mt-3 text-center py-4 text-muted"><p>@lang("No detailed summary available for this version.")</p></div>';
                }
                
                return content;
            }

            async markPopupAsViewed() {
                 try {
                    await fetch(this.markViewedUrl, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        }
                    });
                } catch (error) {
                    console.error('Error marking changelog as viewed:', error);
                }
            }

        }

        // Initialize
        new ChangelogPopup();

    })(jQuery);
</script>
@endpush
