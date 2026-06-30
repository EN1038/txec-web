<footer class="footer">
    <div class="footer-top">
        <div class="footer-brand">
            <div class="footer-logo">
                <img src="{{ asset('images/artwork/Logo TXEC-03.png') }}" alt="TXEC Logo">
            </div>
            <div class="footer-tagline">
                Thailand Threat eXchange and Enhanced Cybersecurity<br>
                ศูนย์กลางในการแบ่งปันข้อมูลภัยคุกคามทางไซเบอร์<br>
                ให้กับทุกหน่วยงานทุกองค์กร
            </div>
        </div>

        <div class="footer-company">
            <p>
                {!! nl2br(e(\App\Models\SiteSetting::getSetting('footer_address', "บริษัท โซ ซีเคียว จำกัด\nเลขที่ 410/34 ชอย รัชดาภิเษก 24 ถนน รัชดาภิเษก\nแขวงสามเสนนอก เขตห้วยขวาง กรุงเทพฯ 10310"))) !!}
            </p>
            <div class="footer-contacts">
                <div class="contact-pill">
                    <div class="contact-pill-icon"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg></div>
                    <span>{{ \App\Models\SiteSetting::getSetting('footer_phone', '02-511-2422') }}</span>
                </div>
                <a href="{{ \App\Models\SiteSetting::getSetting('footer_facebook_url', 'https://www.facebook.com/SOSECURE.CO.TH/') }}" target="_blank" class="contact-pill" style="text-decoration:none; color:#fff; transition:background-color 0.2s;">
                    <div class="contact-pill-icon" style="color:#fff;"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path></svg></div>
                    <span style="color:#fff;">{{ \App\Models\SiteSetting::getSetting('footer_facebook_name', 'TXECThailand') }}</span>
                </a>
                <div class="contact-pill">
                    <div class="contact-pill-icon"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="2" y1="12" x2="22" y2="12"></line><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path></svg></div>
                    <span>{{ \App\Models\SiteSetting::getSetting('footer_website', 'txec.sosecure.co.th') }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="footer-bottom">
        © {{ date('Y') }} TXEC — Thailand Threat eXchange and Enhanced Cybersecurity by SOSECURE. All rights reserved.
    </div>
</footer>
