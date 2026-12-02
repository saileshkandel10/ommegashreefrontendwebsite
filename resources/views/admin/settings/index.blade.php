<x-admin.layout.app :pageTitle="'Site Settings'">
    <div class="admin-page-header">
        <div>
            <h1 class="admin-page-title">Site Settings</h1>
            <p class="admin-page-subtitle">Configure global site settings, SEO, and social links</p>
        </div>
    </div>

    <form action="{{ route('admin.settings.update') }}" method="POST" class="admin-form">
        @csrf

        <h3 style="font-family:Sora; font-size:16px; font-weight:600; margin-bottom:20px; color:var(--color-text);">General Information</h3>
        <div class="form-row">
            <div class="form-group">
                <label class="form-label" for="site_name">Site Name</label>
                <input type="text" class="form-input" id="site_name" name="site_name" value="{{ $settings['site_name'] ?? '' }}" placeholder="Om Megashree Pharmaceuticals">
            </div>
            <div class="form-group">
                <label class="form-label" for="site_tagline">Tagline</label>
                <input type="text" class="form-input" id="site_tagline" name="site_tagline" value="{{ $settings['site_tagline'] ?? '' }}" placeholder="Ahead together.">
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label class="form-label" for="site_email">Email</label>
                <input type="email" class="form-input" id="site_email" name="site_email" value="{{ $settings['site_email'] ?? '' }}" placeholder="info@megashree.com">
            </div>
            <div class="form-group">
                <label class="form-label" for="site_phone">Phone</label>
                <input type="text" class="form-input" id="site_phone" name="site_phone" value="{{ $settings['site_phone'] ?? '' }}" placeholder="+977-XX-XXXXXXX">
            </div>
        </div>
        <div class="form-group">
            <label class="form-label" for="site_address">Address</label>
            <textarea class="form-textarea" id="site_address" name="site_address" rows="3" placeholder="Street, City, District">{{ $settings['site_address'] ?? '' }}</textarea>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label class="form-label" for="site_city">City</label>
                <input type="text" class="form-input" id="site_city" name="site_city" value="{{ $settings['site_city'] ?? '' }}" placeholder="Bharatpur">
            </div>
            <div class="form-group">
                <label class="form-label" for="site_country">Country</label>
                <input type="text" class="form-input" id="site_country" name="site_country" value="{{ $settings['site_country'] ?? '' }}" placeholder="Nepal">
            </div>
            <div class="form-group">
                <label class="form-label" for="site_postal_code">Postal Code</label>
                <input type="text" class="form-input" id="site_postal_code" name="site_postal_code" value="{{ $settings['site_postal_code'] ?? '' }}" placeholder="44200">
            </div>
        </div>

        <h3 style="font-family:Sora; font-size:16px; font-weight:600; margin:32px 0 20px; color:var(--color-text);">Google Maps</h3>
        <div class="form-group">
            <label class="form-label" for="google_maps_embed">Google Maps Embed URL</label>
            <input type="text" class="form-input" id="google_maps_embed" name="google_maps_embed" value="{{ $settings['google_maps_embed'] ?? '' }}" placeholder="https://www.google.com/maps/embed?pb=...">
            <p class="form-help">Paste the full embed iframe src URL from Google Maps</p>
        </div>

        <h3 style="font-family:Sora; font-size:16px; font-weight:600; margin:32px 0 20px; color:var(--color-text);">SEO Settings</h3>
        <div class="form-group">
            <label class="form-label" for="meta_title">Meta Title</label>
            <input type="text" class="form-input" id="meta_title" name="meta_title" value="{{ $settings['meta_title'] ?? '' }}" placeholder="Om Megashree Pharmaceuticals - Quality Medicines for Nepal">
        </div>
        <div class="form-group">
            <label class="form-label" for="meta_description">Meta Description</label>
            <textarea class="form-textarea" id="meta_description" name="meta_description" rows="3" placeholder="Leading pharmaceutical manufacturer in Nepal...">{{ $settings['meta_description'] ?? '' }}</textarea>
        </div>
        <div class="form-group">
            <label class="form-label" for="meta_keywords">Meta Keywords</label>
            <input type="text" class="form-input" id="meta_keywords" name="meta_keywords" value="{{ $settings['meta_keywords'] ?? '' }}" placeholder="pharmaceutical, Nepal, medicines, manufacturing, cGMP">
        </div>
        <div class="form-group">
            <label class="form-label" for="og_image">Open Graph Image</label>
            <input type="text" class="form-input" id="og_image" name="og_image" value="{{ $settings['og_image'] ?? '' }}" placeholder="/images/og-default.jpg">
            <p class="form-help">Image used when sharing on social media (1200x630px recommended)</p>
        </div>

        <h3 style="font-family:Sora; font-size:16px; font-weight:600; margin:32px 0 20px; color:var(--color-text);">Social Media Links</h3>
        <div class="form-row">
            <div class="form-group">
                <label class="form-label" for="facebook_url">Facebook</label>
                <input type="url" class="form-input" id="facebook_url" name="facebook_url" value="{{ $settings['facebook_url'] ?? '' }}" placeholder="https://facebook.com/...">
            </div>
            <div class="form-group">
                <label class="form-label" for="twitter_url">Twitter/X</label>
                <input type="url" class="form-input" id="twitter_url" name="twitter_url" value="{{ $settings['twitter_url'] ?? '' }}" placeholder="https://twitter.com/...">
            </div>
            <div class="form-group">
                <label class="form-label" for="linkedin_url">LinkedIn</label>
                <input type="url" class="form-input" id="linkedin_url" name="linkedin_url" value="{{ $settings['linkedin_url'] ?? '' }}" placeholder="https://linkedin.com/...">
            </div>
            <div class="form-group">
                <label class="form-label" for="instagram_url">Instagram</label>
                <input type="url" class="form-input" id="instagram_url" name="instagram_url" value="{{ $settings['instagram_url'] ?? '' }}" placeholder="https://instagram.com/...">
            </div>
            <div class="form-group">
                <label class="form-label" for="youtube_url">YouTube</label>
                <input type="url" class="form-input" id="youtube_url" name="youtube_url" value="{{ $settings['youtube_url'] ?? '' }}" placeholder="https://youtube.com/...">
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                Save Settings
            </button>
        </div>
    </form>
</x-admin.layout.app>