@extends('layouts.txec')

@section('title', 'กิจกรรม — TXEC Thailand Threat eXchange and Enhanced Cybersecurity')

@section('styles')
  <style>
    /* ── PAGE HERO ── */
    .page-hero {
      background: url('{{ asset('images/artwork/BG.png') }}') center center/cover no-repeat;
      padding: 64px 80px 52px;
      color: #fff;
      position: relative;
      overflow: hidden;
    }

    .page-hero::before {
      content: '';
      position: absolute;
      inset: 0;
      background: rgba(8, 16, 64, 0.60);
    }

    .page-hero>* {
      position: relative;
      z-index: 1;
    }

    .eyebrow {
      font-size: 13px;
      font-weight: 700;
      letter-spacing: 2px;
      text-transform: uppercase;
      color: rgba(255, 255, 255, .55);
      display: block;
      margin-bottom: 12px;
    }

    .page-hero h1 {
      font-size: 36px;
      font-weight: 800;
      line-height: 1.25;
      margin-bottom: 12px;
    }

    .page-hero h1 span {
      color: #93C5FD;
    }

    .page-hero p {
      font-size: 16px;
      color: rgba(255, 255, 255, .70);
      line-height: 1.7;
      margin-bottom: 24px;
      max-width: none;
      text-align: left;
    }

    @media(max-width:768px) {
      .hide-mobile { display: none; }
    }

    /* Filter tabs */
    .filter-tabs {
      display: flex;
      gap: 8px;
      flex-wrap: wrap;
    }

    .filter-tab {
      padding: 6px 18px;
      border-radius: 20px;
      font-size: 13px;
      font-weight: 600;
      cursor: pointer;
      border: 1.5px solid rgba(255, 255, 255, .25);
      color: rgba(255, 255, 255, .65);
      background: transparent;
      font-family: 'Sarabun', sans-serif;
      transition: all .15s;
    }

    .filter-tab:hover {
      border-color: rgba(255, 255, 255, .5);
      color: #fff;
    }

    .filter-tab.active {
      background: var(--blue2);
      border-color: var(--blue2);
      color: #fff;
    }

    /* ── SECTION WRAPPER ── */
    .section {
      padding: 56px 80px;
    }

    .section.alt {
      background: var(--light-bg);
    }

    .section-eyebrow {
      font-size: 12px;
      font-weight: 800;
      letter-spacing: 2px;
      text-transform: uppercase;
      color: var(--blue2);
      display: block;
      margin-bottom: 8px;
    }

    .section-title {
      font-size: 24px;
      font-weight: 800;
      color: var(--navy);
      margin-bottom: 6px;
    }

    .section-sub {
      font-size: 14px;
      color: var(--text-muted);
      margin-bottom: 32px;
    }

    /* ── FEATURED UPCOMING ── */
    .featured-card {
      background: linear-gradient(135deg, #0d1b3e, #192C84);
      border-radius: 16px;
      overflow: hidden;
      display: grid;
      grid-template-columns: 220px 1fr 200px;
      margin-bottom: 16px;
    }

    @media(max-width:900px) {
      .featured-card {
        grid-template-columns: 1fr;
      }
    }

    .feat-cover {
      position: relative;
      height: 100%;
      min-height: 293px;
      background: rgba(0, 0, 0, .25);
      overflow: hidden;
      flex-shrink: 0;
    }

    .feat-cover img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
      opacity: .85;
    }

    .feat-cover.empty {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      gap: 8px;
      border-right: 1px dashed rgba(255, 255, 255, .12);
    }

    @media(max-width:900px) {
      .feat-cover.empty {
        border-right: none;
        border-bottom: 1px dashed rgba(255, 255, 255, .12);
      }
    }

    .feat-cover.empty .fc-icon {
      font-size: 32px;
      opacity: .25;
    }

    .feat-cover.empty .fc-label {
      font-size: 11px;
      color: rgba(255, 255, 255, .35);
      font-weight: 600;
      text-align: center;
      line-height: 1.5;
    }

    .feat-body {
      padding: 28px 32px;
    }

    @media(max-width:640px) {
      .feat-body {
        padding: 20px 16px;
      }
    }

    .feat-badges {
      display: flex;
      gap: 8px;
      align-items: center;
      margin-bottom: 12px;
      flex-wrap: wrap;
    }

    .badge-live {
      background: #DC2626;
      color: #fff;
      font-size: 10px;
      font-weight: 800;
      letter-spacing: 1px;
      padding: 3px 10px;
      border-radius: 4px;
    }

    .badge-type {
      background: rgba(255, 255, 255, .12);
      color: rgba(255, 255, 255, .8);
      font-size: 10px;
      font-weight: 700;
      padding: 3px 10px;
      border-radius: 4px;
    }

    .feat-title {
      font-size: 20px;
      font-weight: 800;
      color: #fff;
      line-height: 1.3;
      margin-bottom: 8px;
    }

    .feat-desc {
      font-size: 13px;
      color: rgba(255, 255, 255, .60);
      line-height: 1.65;
      margin-bottom: 18px;
    }

    .feat-meta {
      display: flex;
      gap: 20px;
      flex-wrap: wrap;
      margin-bottom: 20px;
    }

    .feat-meta-item {
      display: flex;
      align-items: center;
      gap: 6px;
      font-size: 13px;
      color: rgba(255, 255, 255, .65);
    }

    .feat-meta-icon {
      font-size: 15px;
    }

    .feat-actions {
      display: flex;
      gap: 10px;
      flex-wrap: wrap;
    }

    @media(max-width:900px) {
      .feat-desc {
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
      }
      .feat-actions {
        flex-direction: column;
      }
      .feat-actions a {
        width: 100%;
        text-align: center;
        box-sizing: border-box;
      }
    }

    .btn-primary {
      background: #2563EB;
      color: #fff;
      font-size: 13px;
      font-weight: 700;
      padding: 10px 24px;
      border-radius: 8px;
      text-decoration: none;
      border: none;
      cursor: pointer;
      font-family: 'Sarabun', sans-serif;
      transition: background .15s;
    }

    .btn-primary:hover {
      background: #1d4ed8;
    }

    .btn-outline-white {
      background: transparent;
      border: 1.5px solid rgba(255, 255, 255, .3);
      color: rgba(255, 255, 255, .8);
      font-size: 13px;
      font-weight: 600;
      padding: 10px 20px;
      border-radius: 8px;
      text-decoration: none;
      cursor: pointer;
      font-family: 'Sarabun', sans-serif;
      transition: all .15s;
    }

    .btn-outline-white:hover {
      border-color: rgba(255, 255, 255, .6);
      color: #fff;
    }

    .badge-members {
      background: rgba(251, 191, 36, .18);
      color: #FCD34D;
      font-size: 10px;
      font-weight: 800;
      letter-spacing: .5px;
      padding: 3px 10px;
      border-radius: 4px;
      border: 1px solid rgba(251, 191, 36, .3);
    }

    .feat-members-notice {
      display: flex;
      align-items: flex-start;
      gap: 8px;
      background: rgba(251, 191, 36, .1);
      border: 1px solid rgba(251, 191, 36, .25);
      border-radius: 8px;
      padding: 10px 14px;
      margin-bottom: 14px;
      font-size: 12.5px;
      color: rgba(255, 255, 255, .75);
      line-height: 1.55;
    }

    .feat-members-notice strong {
      color: #FCD34D;
    }

    .fmn-icon {
      font-size: 15px;
      flex-shrink: 0;
      margin-top: 1px;
    }

    .feat-calendar {
      background: rgba(37, 99, 235, 0.25);
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      gap: 12px;
      padding: 24px 16px;
    }

    .date-box {
      text-align: center;
    }

    .date-box .day {
      color: #fff;
      font-size: 44px;
      font-weight: 900;
      line-height: 1;
    }

    .date-box .month {
      color: #93C5FD;
      font-size: 14px;
      font-weight: 700;
      margin-top: 2px;
    }

    .date-box .year {
      color: rgba(255, 255, 255, .4);
      font-size: 12px;
    }

    .countdown-pill {
      background: rgba(255, 255, 255, .1);
      border-radius: 8px;
      padding: 8px 16px;
      text-align: center;
    }

    .countdown-pill .cd-label {
      color: rgba(255, 255, 255, .5);
      font-size: 10px;
      font-weight: 600;
    }

    .countdown-pill .cd-val {
      color: #FCD34D;
      font-size: 15px;
      font-weight: 800;
    }

    .slots-text {
      color: rgba(255, 255, 255, .5);
      font-size: 11px;
      text-align: center;
    }

    /* ── NO UPCOMING ── */
    .no-upcoming {
      background: var(--light-bg);
      border-radius: 12px;
      padding: 32px;
      text-align: center;
      margin-bottom: 16px;
    }

    .no-upcoming p {
      color: var(--text-muted);
      font-size: 14px;
    }

    /* ── ACTIVITY TYPE CHIPS ── */
    .type-chip {
      display: inline-block;
      font-size: 11px;
      font-weight: 700;
      padding: 3px 10px;
      border-radius: 4px;
      letter-spacing: .5px;
    }

    .chip-talk {
      background: #DBEAFE;
      color: #1d4ed8;
    }

    .chip-workshop {
      background: #EDE9FE;
      color: #5b21b6;
    }

    .chip-webinar {
      background: #D1FAE5;
      color: #065F46;
    }

    .chip-exclusive {
      background: #FEF3C7;
      color: #92400E;
    }

    /* ── PAST EVENTS ── */
    .past-list {
      display: flex;
      flex-direction: column;
      gap: 0;
    }

    .past-item {
      border: 1px solid var(--g200);
      border-radius: 12px;
      overflow: hidden;
      margin-bottom: 12px;
      transition: box-shadow .2s;
    }

    .past-item:hover {
      box-shadow: 0 4px 16px rgba(25, 44, 132, .08);
    }

    .past-item-head {
      display: flex;
      align-items: center;
      gap: 16px;
      padding: 14px 20px;
      cursor: pointer;
      background: #fff;
      user-select: none;
    }

    .past-item-head:hover {
      background: #FAFAFA;
    }

    .past-date-box {
      background: var(--g100);
      border-radius: 8px;
      padding: 6px 10px;
      text-align: center;
      min-width: 48px;
      flex-shrink: 0;
    }

    .past-date-box .d {
      font-size: 18px;
      font-weight: 800;
      color: var(--navy);
      line-height: 1;
    }

    .past-date-box .m {
      font-size: 10px;
      color: var(--text-muted);
    }

    .past-info {
      flex: 1;
      min-width: 0;
    }

    .past-title {
      font-size: 14px;
      font-weight: 700;
      color: var(--navy);
      margin-bottom: 3px;
    }

    .past-sub {
      font-size: 12px;
      color: var(--text-muted);
    }

    .past-right {
      display: flex;
      align-items: center;
      gap: 10px;
      flex-shrink: 0;
    }

    .past-toggle {
      font-size: 18px;
      color: var(--text-muted);
      transition: transform .25s;
    }

    .past-item.open .past-toggle {
      transform: rotate(180deg);
    }

    /* Accordion body */
    .past-body {
      display: none;
      background: #FAFAFA;
      border-top: 1px solid var(--g200);
      padding: 20px 20px 20px 84px;
    }

    .past-item.open .past-body {
      display: block;
    }

    .past-body-desc {
      font-size: 13px;
      color: var(--text-muted);
      line-height: 1.7;
      margin-bottom: 16px;
    }

    .resources-title {
      font-size: 12px;
      font-weight: 800;
      letter-spacing: 1.5px;
      text-transform: uppercase;
      color: var(--navy);
      margin-bottom: 10px;
    }

    .resource-list {
      display: flex;
      flex-direction: column;
      gap: 8px;
      max-height: 290px;
      overflow-y: auto;
      padding-right: 4px;
    }
    .resource-list::-webkit-scrollbar { width: 4px; }
    .resource-list::-webkit-scrollbar-thumb { background: var(--g200); border-radius: 4px; }

    .resource-item {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 10px 14px;
      border-radius: 8px;
      border: 1px solid var(--g200);
      background: #fff;
    }

    .resource-icon {
      font-size: 20px;
      flex-shrink: 0;
    }

    .resource-info {
      flex: 1;
    }

    .resource-name {
      font-size: 13px;
      font-weight: 600;
      color: var(--navy);
    }

    .resource-meta {
      font-size: 11px;
      color: var(--text-muted);
    }

    .resource-btn {
      font-size: 12px;
      font-weight: 700;
      padding: 6px 14px;
      border-radius: 6px;
      text-decoration: none;
      white-space: nowrap;
      min-width: 90px;
      text-align: center;
      display: inline-block;
      box-sizing: border-box;
    }

    .resource-btn.open {
      background: var(--navy);
      color: #fff;
    }

    .resource-btn.open:hover {
      background: #0f1f5e;
    }

    .resource-btn.watch {
      background: #DC2626;
      color: #fff;
    }

    .resource-btn.watch:hover {
      background: #B91C1C;
    }

    /* Locked resource */
    .resource-item.locked {
      background: #FFFBEB;
      border-color: #FDE68A;
    }

    .resource-btn.locked-btn {
      background: #FEF3C7;
      color: #92400E;
      cursor: not-allowed;
    }

    .lock-notice {
      font-size: 11px;
      color: #92400E;
      margin-top: 2px;
    }

    /* ── EVENT PHOTOS ── */
    .event-photos {
      padding: 0 20px 12px 84px;
      background: #fff;
      border-top: 1px solid var(--g200);
    }

    .event-photos.has-photos {
      border-top: none;
      padding-top: 10px;
    }

    .event-photos-label {
      font-size: 11px;
      font-weight: 800;
      letter-spacing: 1.5px;
      text-transform: uppercase;
      color: var(--text-muted);
      margin-bottom: 8px;
    }

    .photos-strip {
      display: flex;
      gap: 8px;
      overflow-x: auto;
      padding-bottom: 4px;
      scrollbar-width: thin;
      scrollbar-color: var(--g200) transparent;
    }

    .photos-strip::-webkit-scrollbar {
      height: 3px;
    }

    .photos-strip::-webkit-scrollbar-track {
      background: transparent;
    }

    .photos-strip::-webkit-scrollbar-thumb {
      background: var(--g200);
      border-radius: 2px;
    }

    .photo-slot {
      flex-shrink: 0;
      width: 110px;
      height: 74px;
      border-radius: 7px;
      overflow: hidden;
      border: 1.5px dashed var(--g200);
      background: #F9FAFB;
      position: relative;
      cursor: pointer;
      transition: border-color .15s, box-shadow .15s;
    }

    .photo-slot:hover {
      border-color: var(--blue2);
      box-shadow: 0 2px 10px rgba(37, 99, 235, .15);
    }

    .photo-slot img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
    }

    .photo-slot.empty {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      gap: 3px;
    }

    .photo-slot.empty .photo-icon {
      font-size: 20px;
      opacity: .25;
    }

    .photo-slot.empty .photo-label {
      font-size: 10px;
      color: var(--text-muted);
      font-weight: 500;
      text-align: center;
      line-height: 1.3;
      opacity: .7;
    }

    /* Lightbox */
    .lb-overlay {
      display: none;
      position: fixed;
      inset: 0;
      background: rgba(0, 0, 0, .88);
      z-index: 1000;
      align-items: center;
      justify-content: center;
      cursor: zoom-out;
    }

    .lb-overlay.open {
      display: flex;
    }

    .lb-img {
      max-width: 90vw;
      max-height: 85vh;
      border-radius: 10px;
      object-fit: contain;
      box-shadow: 0 0 60px rgba(0, 0, 0, .6);
    }

    .lb-close {
      position: fixed;
      top: 20px;
      right: 28px;
      color: #fff;
      font-size: 32px;
      cursor: pointer;
      opacity: .75;
      line-height: 1;
      font-weight: 300;
    }

    .lb-close:hover {
      opacity: 1;
    }

    .lb-nav {
      position: fixed;
      top: 50%;
      transform: translateY(-50%);
      color: #fff;
      font-size: 36px;
      cursor: pointer;
      opacity: .6;
      padding: 12px;
      line-height: 1;
    }

    .lb-nav:hover {
      opacity: 1;
    }

    .lb-prev {
      left: 16px;
    }

    .lb-next {
      right: 16px;
    }

    /* ── SPEAKER BADGE ── */
    .speaker-row {
      display: flex;
      align-items: center;
      gap: 8px;
      margin-bottom: 14px;
    }

    .speaker-avatar {
      width: 32px;
      height: 32px;
      border-radius: 50%;
      background: var(--light-bg);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 16px;
      flex-shrink: 0;
    }

    .speaker-name {
      font-size: 13px;
      font-weight: 700;
      color: var(--navy);
    }

    .speaker-role {
      font-size: 11px;
      color: var(--text-muted);
    }

    /* ── NOTIFY BANNER ── */
    .notify-banner {
      background: url('{{ asset('images/artwork/BG.png') }}') center center/cover no-repeat;
      border-radius: 14px;
      padding: 28px 32px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 24px;
      flex-wrap: wrap;
      position: relative;
      overflow: hidden;
    }

    .notify-banner::before {
      content: '';
      position: absolute;
      inset: 0;
      background: rgba(8, 16, 64, 0.65);
    }

    .notify-banner>* {
      position: relative;
      z-index: 1;
    }

    .notify-text h3 {
      color: #fff;
      font-size: 18px;
      font-weight: 800;
      margin-bottom: 6px;
    }

    .notify-text p {
      color: rgba(255, 255, 255, .65);
      font-size: 13px;
    }

    .btn-white {
      background: #fff;
      color: var(--navy);
      font-size: 13px;
      font-weight: 800;
      padding: 11px 24px;
      border-radius: 8px;
      text-decoration: none;
      white-space: nowrap;
      transition: all .15s;
    }

    .btn-white:hover {
      background: #EFF6FF;
      color: var(--blue2);
    }

    /* ── RESPONSIVE ── */
    @media(max-width:900px) {
      .featured-card {
        grid-template-columns: 1fr;
      }

      .feat-cover {
        height: auto;
        aspect-ratio: 3/4;
        border-right: none;
        border-bottom: 1px dashed rgba(255, 255, 255, .12);
      }

      .feat-calendar {
        flex-direction: row;
        justify-content: space-around;
        padding: 16px 20px;
      }

      .section,
      .page-hero {
        padding: 40px 24px;
      }

      .notify-banner {
        flex-direction: column;
        text-align: center;
      }
    }

    @media(max-width:640px) {
      .page-hero h1 {
        font-size: 26px;
      }

      .filter-tabs {
        gap: 6px;
      }

      .filter-tab {
        font-size: 12px;
        padding: 5px 12px;
      }

      .past-body {
        padding: 16px;
      }

      .past-item-head {
        flex-wrap: wrap;
        position: relative;
      }

      .past-info {
        flex: 1 1 50%;
        padding-right: 24px;
      }

      .past-right {
        width: 100%;
        padding-left: 64px;
        margin-top: 4px;
        justify-content: flex-start;
        flex-wrap: wrap;
      }

      .past-toggle {
        position: absolute;
        right: 20px;
        top: 24px;
      }

      .event-photos {
        padding: 0 16px 12px 16px;
      }
    }
  </style>
@endsection

@section('content')
  <!-- ─── PAGE HERO ─── -->
  <div class="page-hero">
    <span class="eyebrow"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
        style="vertical-align:text-bottom;margin-right:4px;">
        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
        <line x1="16" y1="2" x2="16" y2="6"></line>
        <line x1="8" y1="2" x2="8" y2="6"></line>
        <line x1="3" y1="10" x2="21" y2="10"></line>
      </svg> กิจกรรม TXEC</span>
    <h1>กิจกรรมและ<span>ความรู้ด้านไซเบอร์</span></h1>
    <p>Threat Talk, Workshop, Webinar และกิจกรรมอื่นๆ จากผู้เชี่ยวชาญ<br class="hide-mobile">จัดขึ้นเดือนละครั้ง เปิดให้สมาชิกทุกระดับเข้าร่วมฟรี</p>
    <div class="filter-tabs" id="filter-tabs">
      <button class="filter-tab active" onclick="filterEvents('all', this)">ทั้งหมด</button>
      @foreach($eventTypes as $category)
        <button class="filter-tab" onclick="filterEvents('category-{{ $category->id }}', this)">
          {{ $category->name_th }}
        </button>
      @endforeach
      <button class="filter-tab" onclick="filterEvents('exclusive', this)"><svg width="12" height="12" viewBox="0 0 24 24"
          fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
          style="vertical-align:text-bottom;margin-right:2px;">
          <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
          <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
        </svg> สมาชิกเท่านั้น</button>
    </div>
  </div>

  <!-- ─── UPCOMING ─── -->
  <div class="section" style="padding-bottom:16px;">
    <span class="section-eyebrow"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
        style="vertical-align:text-bottom;margin-right:4px;">
        <line x1="12" y1="17" x2="12" y2="22"></line>
        <path
          d="M5 17h14v-1.76a2 2 0 0 0-1.11-1.79l-1.78-.9A2 2 0 0 1 15 11.24V6a3 3 0 0 0-3-3 3 3 0 0 0-3 3v5.24a2 2 0 0 1-1.11 1.31l-1.78.9A2 2 0 0 0 5 15.24Z">
        </path>
      </svg> กิจกรรมที่กำลังจะมาถึง</span>
    <div class="section-title">อย่าพลาด ลงทะเบียนล่วงหน้าได้เลย</div>
    <p class="section-sub">กิจกรรมทุกงานเปิดให้สมาชิกลงทะเบียนก่อน 7 วัน</p>

    @if($featured)
      <div class="featured-card"
        data-type="{{ $featured->category ? 'category-' . $featured->category->id : '' }} {{ $featured->access_level === 'exclusive' ? 'exclusive' : '' }}">
        <div class="feat-cover {{ !$featured->featured_image ? 'empty' : '' }}" id="feat-cover">
          @if($featured->featured_image)
            <img src="{{ Storage::url($featured->featured_image) }}" alt="{{ $featured->title }}">
          @else
            <span class="fc-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                <circle cx="8.5" cy="8.5" r="1.5"></circle>
                <polyline points="21 15 16 10 5 21"></polyline>
              </svg></span>
            <span class="fc-label">ใส่รูป<br>ปกงาน</span>
          @endif
        </div>
        <div class="feat-body">
          <div class="feat-badges">
            <span class="badge-live">UPCOMING</span>
            @if($featured->category)
              <span class="badge-type"
                style="background-color: {{ $featured->category->bg_color ?? '#E5E7EB' }}; color: {{ $featured->category->text_color ?? '#4B5563' }};">{{ $featured->category->name_th }}</span>
            @endif
            @if($featured->event_location)
              <span class="badge-type"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                  stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                  style="vertical-align:text-bottom;margin-right:2px;">
                  <circle cx="12" cy="12" r="10"></circle>
                  <line x1="2" y1="12" x2="22" y2="12"></line>
                  <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path>
                </svg> {{ $featured->event_location }}</span>
            @endif
            @if($featured->access_level === 'exclusive')
              <span class="badge-members"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                  stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                  style="vertical-align:text-bottom;margin-right:2px;">
                  <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                  <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                </svg> สมาชิกเท่านั้น</span>
            @endif
          </div>
          <div class="feat-title">{{ $featured->title }}</div>
          <div class="feat-desc">
            {{ $featured->excerpt ?: Str::limit(html_entity_decode(strip_tags($featured->content)), 120) }}
          </div>

          @if($featured->access_level === 'exclusive')
            <div class="feat-members-notice">
              <span class="fmn-icon"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                  stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                  <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                </svg></span>
              <span>กิจกรรมนี้สำรองสิทธิ์สำหรับ<strong>สมาชิก TXEC ทุกระดับ</strong> —
                สมัครฟรีเพื่อรับสิทธิ์เข้าร่วมและรับแจ้งเตือน</span>
            </div>
          @endif

          @php
            $featTimeRange = '';
            if (!empty($featured->agenda_json) && is_array($featured->agenda_json)) {
              $agendaArray = $featured->agenda_json;
              if (count($agendaArray) > 0) {
                $firstItem = $agendaArray[0];
                $lastItem = end($agendaArray);
                $firstTimeStr = trim(explode('-', $firstItem['time'] ?? '')[0]);
                $lastTimeParts = explode('-', $lastItem['time'] ?? '');
                $lastTimeStr = trim(count($lastTimeParts) > 1 ? $lastTimeParts[1] : $lastTimeParts[0]);

                if ($firstTimeStr && $lastTimeStr && $firstTimeStr !== $lastTimeStr) {
                  $featTimeRange = $firstTimeStr . ' - ' . $lastTimeStr . ' น.';
                } elseif ($firstTimeStr) {
                  $featTimeRange = $firstTimeStr . ' น.';
                }
              }
            }
          @endphp
          <div class="feat-meta">
            <div class="feat-meta-item"><span class="feat-meta-icon"><svg width="16" height="16" viewBox="0 0 24 24"
                  fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                  <line x1="16" y1="2" x2="16" y2="6"></line>
                  <line x1="8" y1="2" x2="8" y2="6"></line>
                  <line x1="3" y1="10" x2="21" y2="10"></line>
                </svg></span>{{ $featured->event_date ? $featured->event_date->translatedFormat('d F Y') : 'วันที่จะประกาศเร็วๆ นี้' }}
            </div>
            @if($featTimeRange)
              <div class="feat-meta-item"><span class="feat-meta-icon"><svg width="16" height="16" viewBox="0 0 24 24"
                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"></circle>
                    <polyline points="12 6 12 12 16 14"></polyline>
                  </svg></span>{{ $featTimeRange }}</div>
            @endif
            @if($featured->event_location)
              <div class="feat-meta-item"><span class="feat-meta-icon"><svg width="16" height="16" viewBox="0 0 24 24"
                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                    <circle cx="12" cy="10" r="3"></circle>
                  </svg></span>{{ $featured->event_location }}</div>
            @endif
          </div>
          <div class="feat-actions">
            @if(!empty($featured->register_link))
              <a href="{{ $featured->register_link }}" target="_blank" class="btn-primary">สมัครสมาชิกฟรี
                เพื่อรับสิทธ์เข้าร่วม</a>
            @endif
            <a href="{{ route('txec.about', ['locale' => app()->getLocale()]) }}#contact"
              class="btn-outline-white">สอบถามข้อมูล</a>
          </div>
        </div>
        <div class="feat-calendar">
          <div class="date-box">
            <div class="day">{{ $featured->event_date ? $featured->event_date->translatedFormat('d') : 'TBA' }}</div>
            <div class="month">
              {{ $featured->event_date ? $featured->event_date->translatedFormat('F') : 'ประกาศเร็วๆ นี้' }}</div>
            <div class="year">{{ $featured->event_date ? $featured->event_date->translatedFormat('Y') : '' }}</div>
          </div>
          @if(!auth()->check())
            <div class="countdown-pill">
              <div class="cd-label"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                  stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                  style="vertical-align:text-bottom;margin-right:2px;">
                  <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
                  <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
                </svg> รับแจ้งเตือน</div>
              <div class="cd-val">สมัครสมาชิก</div>
            </div>
            <div class="slots-text">เปิดรับสมัครแล้ว</div>
          @endif
        </div>
      </div>
    @else
      <div class="no-upcoming">
        <p>ขณะนี้ยังไม่มีกิจกรรมที่กำลังจะจัดขึ้น กรุณารอติดตามประกาศจากเรา</p>
      </div>
    @endif
  </div>

  <!-- ─── OTHER UPCOMING ACTIVITIES ─── -->
  @if($upcoming && $upcoming->count() > 0)
    <div class="section" style="padding-top:0;padding-bottom:16px;">
      <span class="section-eyebrow"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
          stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
          style="vertical-align:text-bottom;margin-right:4px;">
          <circle cx="12" cy="12" r="10"></circle>
          <polyline points="12 6 12 12 16 14"></polyline>
        </svg> กิจกรรมอื่นที่กำลังจะมาถึง</span>
      <div class="section-title">กิจกรรมถัดไป</div>
      <p class="section-sub">อีก {{ $upcoming->count() }} กิจกรรมที่กำลังจะจัดขึ้นเร็วๆ นี้</p>

      <div class="past-list">
        @foreach($upcoming as $item)
          <div class="past-item"
            data-type="{{ $item->category ? 'category-' . $item->category->id : '' }} {{ $item->access_level === 'exclusive' ? 'exclusive' : '' }}">
            <div class="past-item-head" onclick="toggleEvent(this.parentElement)">
              <div class="past-date-box">
                <div class="d">{{ $item->event_date ? $item->event_date->translatedFormat('d') : '-' }}</div>
                <div class="m">{{ $item->event_date ? $item->event_date->translatedFormat('M y') : '' }}</div>
              </div>
              <div class="past-info">
                <div class="past-title">{{ $item->title }}</div>
                <div class="past-sub">
                  @if($item->event_location) {{ $item->event_location }} &nbsp;•&nbsp; @endif
                  {!! $item->category ? $item->category->name_th . ' &nbsp;•&nbsp; ' : '' !!}
                  ผู้เข้าร่วม {{ number_format($item->participant_count ?? $item->view_count) }} คน
                </div>
              </div>
              <div class="past-right">
                @if($item->category)
                  <span class="type-chip"
                    style="background-color: {{ $item->category->bg_color ?? '#E5E7EB' }}; color: {{ $item->category->text_color ?? '#4B5563' }};">{{ $item->category->name_th }}</span>
                @endif
                @if($item->access_level === 'exclusive')
                  <span class="type-chip chip-exclusive" style="margin-left:4px;"><svg width="12" height="12"
                      viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                      stroke-linejoin="round" style="vertical-align:text-bottom;margin-right:2px;">
                      <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                      <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                    </svg> สมาชิก</span>
                @endif
                <span class="past-toggle">▾</span>
              </div>
            </div>
            <div class="past-body">
              <div class="past-body-desc">
                {{ $item->excerpt ?: Str::limit(html_entity_decode(strip_tags($item->content)), 200) }}
              </div>
              <div style="display:flex;gap:10px;flex-wrap:wrap;">
                <a href="{{ route('txec.blog.detail', ['locale' => app()->getLocale(), 'id' => $item->frontend_slug]) }}"
                  class="resource-btn open" style="background:var(--navy);color:#fff;">ดูรายละเอียด</a>
              </div>
            </div>
          </div>
        @endforeach
      </div>
    </div>
  @endif

  <!-- ─── PAST EVENTS ─── -->
  <div class="section alt" id="past-events">
    <span class="section-eyebrow"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
        style="vertical-align:text-bottom;margin-right:4px;">
        <path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"></path>
      </svg> กิจกรรมที่ผ่านมา</span>
    <div class="section-title">ย้อนดูสิ่งที่เราได้แบ่งปัน</div>
    <p class="section-sub">Recording และเอกสารประกอบพร้อมให้ดาวน์โหลด — บางส่วนสำรองไว้สำหรับสมาชิก <svg width="14"
        height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
        stroke-linejoin="round" style="vertical-align:text-bottom;">
        <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
        <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
      </svg></p>

    <div class="past-list" id="past-list">
      @foreach($past as $index => $item)
        <div class="past-item"
          data-type="{{ $item->category ? 'category-' . $item->category->id : '' }} {{ $item->access_level === 'exclusive' ? 'exclusive' : '' }}">
          <div class="past-item-head" onclick="toggleEvent(this.parentElement)">
            <div class="past-date-box">
              <div class="d">{{ $item->event_date ? $item->event_date->translatedFormat('d') : '-' }}</div>
              <div class="m">{{ $item->event_date ? $item->event_date->translatedFormat('M y') : '' }}</div>
            </div>
            <div class="past-info">
              <div class="past-title">{{ $item->title }}</div>
              <div class="past-sub">
                @if($item->event_location) {{ $item->event_location }} &nbsp;•&nbsp; @endif
                {!! $item->category ? $item->category->name_th . ' &nbsp;•&nbsp; ' : '' !!}
                ผู้เข้าร่วม {{ number_format($item->participant_count ?? $item->view_count) }} คน
              </div>
            </div>
            <div class="past-right">
              @if($item->category)
                <span class="type-chip"
                  style="background-color: {{ $item->category->bg_color ?? '#E5E7EB' }}; color: {{ $item->category->text_color ?? '#4B5563' }};">
                  {{ $item->category->name_th }}
                </span>
              @endif
              @if($item->access_level === 'exclusive')
                <span class="type-chip chip-exclusive" style="margin-left:4px;"><svg width="12" height="12"
                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round" style="vertical-align:text-bottom;margin-right:2px;">
                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                    <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                  </svg> สมาชิก</span>
              @endif
              <span class="past-toggle">▾</span>
            </div>
          </div>

          <!-- Thumbnail strip -->
          <div class="event-photos {{ !empty($item->gallery_images) ? 'has-photos' : '' }}"
            id="photos-event{{ $item->id }}">
            @if(!empty($item->gallery_images))
              <div class="event-photos-label"><svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                  stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                  style="vertical-align:text-bottom;margin-right:4px;">
                  <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"></path>
                  <circle cx="12" cy="13" r="4"></circle>
                </svg> ภาพบรรยากาศงาน</div>
              <div class="photos-strip">
                @foreach($item->gallery_images as $idx => $img)
                  <div class="photo-slot">
                    <img src="{{ Storage::url($img) }}" alt="Gallery image">
                  </div>
                @endforeach
              </div>
            @endif
          </div>

          <div class="past-body">
            @if($item->speaker_name || $item->cmsAuthor || $item->author || true)
              <div class="speaker-row" style="display:flex;align-items:center;gap:12px;margin-bottom:12px;">
                <div class="speaker-avatar" style="width:36px;height:36px;border-radius:50%;background:var(--g100);display:flex;align-items:center;justify-content:center;color:var(--text-muted);"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                    <circle cx="12" cy="7" r="4"></circle>
                  </svg></div>
                <div>
                  <div class="speaker-name" style="font-size:13px;font-weight:700;color:var(--navy);">
                    @if($item->speaker_name)
                      {{ $item->speaker_name }}
                    @elseif($item->cmsAuthor)
                      {{ $item->cmsAuthor->name }}
                    @else
                      {{ $item->author ? (trim($item->author->firstname . ' ' . $item->author->lastname) ?: $item->author->name ?: 'TXEC Team') : 'TXEC Team' }}
                    @endif
                  </div>
                  <div class="speaker-role" style="font-size:11px;color:var(--text-muted);">
                    @if($item->speaker_name)
                      {{ $item->speaker_title ?: 'วิทยากร' }}
                    @elseif($item->cmsAuthor)
                      ผู้ประกาศกิจกรรม
                    @else
                      {{ ($item->author && $item->author->position) ? $item->author->position : 'SOSECURE & พันธมิตรร่วม' }}
                    @endif
                  </div>
                </div>
              </div>
            @endif
            <div class="past-body-desc">
              {{ $item->excerpt ?: Str::limit(html_entity_decode(strip_tags($item->content)), 200) }}
            </div>

            @if($item->access_level === 'exclusive' && !auth()->check())
              <!-- Locked for non-members -->
              <div style="text-align:center;padding:24px 16px;margin-top:16px;border-top:1px solid var(--g100);">
                <div style="font-size:40px;margin-bottom:12px;opacity:0.3;">
                  <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                    stroke-linecap="round" stroke-linejoin="round" style="display:block;margin:0 auto;">
                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                    <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                  </svg>
                </div>
                <div style="font-size:16px;font-weight:700;color:var(--navy);margin-bottom:8px;">เนื้อหาสำหรับสมาชิกเท่านั้น
                </div>
                <div style="font-size:13px;color:var(--text-muted);margin-bottom:20px;line-height:1.6;">
                  กรุณาเข้าสู่ระบบหรือสมัครสมาชิก<br>เพื่อดูรายละเอียดและดาวน์โหลดเอกสาร</div>
                <div style="display:flex;gap:10px;justify-content:center;flex-wrap:wrap;">
                  <a href="{{ route('login', ['redirect' => route('txec.blog.detail', $item->frontend_slug)]) }}" class="resource-btn open"
                    style="background:var(--navy);color:#fff;">เข้าสู่ระบบ</a>
                  <a href="{{ route('txec.register', ['locale' => app()->getLocale(), 'redirect' => route('txec.blog.detail', $item->frontend_slug)]) }}" class="resource-btn open"
                    style="background:#FEF3C7;color:#92400E;border:1px solid #FDE68A;">สมัครสมาชิก</a>
                </div>
              </div>
            @else
              <div class="resources-title">สื่อและเอกสารประกอบ</div>
              <div class="resource-list">
                @if(empty($item->youtube_url) && (empty($item->resources_json) || !is_array($item->resources_json) || count($item->resources_json) === 0))
                  <div class="resource-item">
                    <div class="resource-icon"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <polygon points="5 3 19 12 5 21 5 3"></polygon>
                      </svg></div>
                    <div class="resource-info">
                      <div class="resource-name">รายละเอียดและวิดีโอ (ถ้ามี)</div>
                      <div class="resource-meta">เปิดหน้ารายละเอียด</div>
                    </div>
                    <a href="{{ route('txec.blog.detail', ['locale' => app()->getLocale(), 'id' => $item->frontend_slug]) }}"
                      class="resource-btn open">ดูเพิ่มเติม</a>
                  </div>
                @endif

                @if(!empty($item->youtube_url))
                  <div class="resource-item">
                    <div class="resource-icon"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <polygon points="5 3 19 12 5 21 5 3"></polygon>
                      </svg></div>
                    <div class="resource-info">
                      <div class="resource-name">วิดีโอบันทึกกิจกรรม</div>
                      <div class="resource-meta">วิดีโอ</div>
                    </div>
                    <a href="{{ route('txec.blog.detail', ['locale' => app()->getLocale(), 'id' => $item->frontend_slug]) }}#video-top"
                      class="resource-btn watch">รับชม</a>
                  </div>
                @endif
                @if($item->resources_json && is_array($item->resources_json))
                  @foreach($item->resources_json as $res)
                    @php
                      $isLocked = ($res['access'] ?? 'public') === 'exclusive' && !auth()->check();
                    @endphp
                    <div class="resource-item {{ $isLocked ? 'locked' : '' }}">
                      <div class="resource-icon">
                        @if(isset($res['type']) && $res['type'] === 'video') <svg width="20" height="20" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polygon points="5 3 19 12 5 21 5 3"></polygon>
                          </svg>
                        @elseif(isset($res['type']) && $res['type'] === 'pdf') <svg width="24" height="24" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"></path>
                            <polyline points="14 2 14 8 20 8"></polyline>
                          </svg>
                        @else <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"></path>
                          </svg>
                        @endif
                      </div>
                      <div class="resource-info">
                        <div class="resource-name">{{ $res['name'] ?? 'เอกสาร' }}</div>
                        @if($isLocked)
                          <div class="resource-meta resource-meta--lock"><svg width="12" height="12" viewBox="0 0 24 24" fill="none"
                              stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                              style="vertical-align:text-bottom;margin-right:2px;">
                              <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                              <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                            </svg> สำหรับสมาชิกเท่านั้น</div>
                          <div class="lock-notice">สมัครสมาชิกฟรีเพื่อเข้าถึง</div>
                        @else
                          <div class="resource-meta">{{ $res['type'] ?? 'ไฟล์' }} • สาธารณะ</div>
                        @endif
                      </div>
                      @if($isLocked)
                        <a href="{{ route('txec.register', ['locale' => app()->getLocale(), 'redirect' => route('txec.blog.detail', $item->frontend_slug)]) }}" class="resource-btn open">สมัครสมาชิก</a>
                      @else
                        <a href="{{ route('txec.download', ['locale' => app()->getLocale(), 'url' => $res['url'], 'name' => $res['name'] ?? '']) }}"
                          class="resource-btn open">ดาวน์โหลด</a>
                      @endif
                    </div>
                  @endforeach
                @endif
              </div>
            @endif
          </div>
        </div>
      @endforeach
    </div>
  </div>

  <!-- ─── NOTIFY CTA ─── -->
  <div class="section" style="padding-top:40px;padding-bottom:56px;">
    <div class="notify-banner">
      <div class="notify-text">
        <h3><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
            stroke-linecap="round" stroke-linejoin="round" style="vertical-align:text-bottom;margin-right:4px;">
            <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
            <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
          </svg> ไม่อยากพลาดกิจกรรมถัดไป?</h3>
        <p>สมาชิก TXEC รับแจ้งเตือนก่อนใคร พร้อมสิทธิ์ลงทะเบียนล่วงหน้า 7 วัน<br>และเข้าถึง Recording +
          เอกสารประกอบหลังงาน</p>
      </div>
      <a href="{{ route('txec.register', ['locale' => app()->getLocale()]) }}" class="btn-white">สมัครสมาชิกฟรี →</a>
    </div>
  </div>

  <!-- Lightbox overlay -->
  <div class="lb-overlay" id="lb-overlay" onclick="lbClose(event)">
    <span class="lb-close" onclick="lbCloseAll()">×</span>
    <span class="lb-nav lb-prev" onclick="lbMove(-1);event.stopPropagation()">‹</span>
    <img class="lb-img" id="lb-img" src="" alt="">
    <span class="lb-nav lb-next" onclick="lbMove(1);event.stopPropagation()">›</span>
  </div>
@endsection

@section('scripts')
  <script>
    /* ── Past Event Accordion ── */
    function toggleEvent(item) {
      var isOpen = item.classList.contains('open');
      document.querySelectorAll('.past-item.open').forEach(function (el) {
        el.classList.remove('open');
      });
      if (!isOpen) item.classList.add('open');
    }

    /* ── Lightbox ── */
    var lbImages = [], lbIndex = 0;
    function lbOpen(imgs, idx) {
      lbImages = imgs; lbIndex = idx;
      document.getElementById('lb-img').src = lbImages[lbIndex];
      document.getElementById('lb-overlay').classList.add('open');
      document.body.style.overflow = 'hidden';
    }
    function lbCloseAll() {
      document.getElementById('lb-overlay').classList.remove('open');
      document.body.style.overflow = '';
    }
    function lbClose(e) { if (e.target === document.getElementById('lb-overlay')) lbCloseAll(); }
    function lbMove(dir) {
      lbIndex = (lbIndex + dir + lbImages.length) % lbImages.length;
      document.getElementById('lb-img').src = lbImages[lbIndex];
    }
    document.addEventListener('keydown', function (e) {
      var ov = document.getElementById('lb-overlay');
      if (!ov.classList.contains('open')) return;
      if (e.key === 'Escape') lbCloseAll();
      if (e.key === 'ArrowLeft') lbMove(-1);
      if (e.key === 'ArrowRight') lbMove(1);
    });

    function initPhotoSlots() {
      document.querySelectorAll('.event-photos').forEach(function (gallery) {
        var slots = gallery.querySelectorAll('.photo-slot:not(.empty)');
        if (slots.length > 0) {
          var srcs = Array.from(slots).map(function (s) { return s.querySelector('img').src; });
          slots.forEach(function (slot, i) {
            slot.addEventListener('click', function () { lbOpen(srcs, i); });
          });
        }
      });
    }
    initPhotoSlots();

    /* ── Filter Tabs ── */
    function filterEvents(type, btn) {
      document.querySelectorAll('.filter-tab').forEach(function (t) { t.classList.remove('active'); });
      btn.classList.add('active');

      var featured = document.querySelector('.featured-card');
      if (featured) {
        var featType = featured.getAttribute('data-type') || '';
        featured.style.display = (type === 'all' || featType.includes(type)) ? '' : 'none';
      }

      document.querySelectorAll('.past-item').forEach(function (item) {
        var itemType = item.getAttribute('data-type') || '';
        if (type === 'all') {
          item.style.display = '';
        } else {
          item.style.display = itemType.includes(type) ? '' : 'none';
        }
      });
    }
  </script>
@endsection