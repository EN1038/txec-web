@php
  $icons = [
    'pages'      => '<path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/>',
    'navigation' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/>',
    'banners'    => '<path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z"/>',
    'cta'        => '<path stroke-linecap="round" stroke-linejoin="round" d="M15.042 21.672L13.684 16.6m0 0l-2.51 2.225.569-9.47 5.227 7.917-3.286-.672zM12 2.25V4.5m5.834.166l-1.591 1.591M20.25 10.5H18M7.757 14.743l-1.59 1.59M6 10.5H3.75m4.007-4.243l-1.59-1.59"/>',
    'media'      => '<path stroke-linecap="round" stroke-linejoin="round" d="M3.75 9.776c.112-.017.227-.026.344-.026h15.812c.117 0 .232.009.344.026m-16.5 0a2.25 2.25 0 00-1.883 2.542l.857 6a2.25 2.25 0 002.227 1.932H19.05a2.25 2.25 0 002.227-1.932l.857-6a2.25 2.25 0 00-1.883-2.542m-16.5 0V6A2.25 2.25 0 016 3.75h3.879a1.5 1.5 0 011.06.44l2.122 2.12a1.5 1.5 0 001.06.44H18A2.25 2.25 0 0120.25 9v.776"/>',
  ];
  $labels = [
    'pages'      => 'จัดการหน้าเว็บ',
    'navigation' => 'จัดการเมนูนำทาง',
    'banners'    => 'จัดการแบนเนอร์และสไลด์',
    'cta'        => 'จัดการ Call to Action',
    'media'      => 'จัดการไฟล์สื่อ',
  ];
  $icon = $icons[$page] ?? $icons['pages'];
  $label = $labels[$page] ?? 'จัดการเนื้อหา';
@endphp
@extends('layouts.admin')
@section('title', $label)
@section('page-title', $label)
@section('breadcrumb') เว็บไซต์ › {{ $label }} @endsection
@section('content')
<div class="card">
  <div class="placeholder-page">
    <div class="placeholder-icon">
      <svg fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor">
        {!! $icon !!}
      </svg>
    </div>
    <h2>{{ $label }}</h2>
    <p>ฟีเจอร์นี้กำลังอยู่ระหว่างการพัฒนา<br>จะเปิดให้ใช้งานในเร็วๆ นี้</p>
    <span class="badge-coming">🚧 Coming Soon</span>
  </div>
</div>
@endsection
