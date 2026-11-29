@extends('layouts.trangchu')
@section('title', ($tin->meta_title ?: $tin->tieu_de) . ' - Lê Gia Phát Water')
@section('content')
    <main class="container" style="padding:35px 0 70px"><a href="{{ route('tin-tuc.index') }}" style="color:#087ac4">← Tất
            cả tin tức</a>
        <div style="display:grid;grid-template-columns:minmax(0,2.5fr) minmax(240px,1fr);gap:35px;margin-top:22px"
            class="tin-detail-grid">
            <article style="background:white;border:1px solid #e4edf5;border-radius:12px;padding:clamp(18px,3vw,36px)">
                <div style="color:#087ac4;font-size:14px">{{ $tin->danhMuc?->ten_danh_muc }} ·
                    {{ $tin->ngay_dang?->format('d/m/Y') }} · {{ number_format($tin->luot_xem) }} lượt xem</div>
                <h1 style="font-size:clamp(26px,3vw,38px);line-height:1.3;color:#19344b;margin:16px 0">{{ $tin->tieu_de }}
                </h1>@if($tin->tom_tat)
                <p style="font-size:18px;color:#52667a;font-weight:600">{{ $tin->tom_tat }}</p>@endif
                @if($tin->anh_dai_dien)<img src="{{ asset('storage/' . $tin->anh_dai_dien) }}"
                alt="{{ $tin->anh_alt ?: $tin->tieu_de }}" style="width:100%;border-radius:9px;margin:22px 0">@endif<div
                    style="white-space:pre-line;line-height:1.9;font-size:17px;overflow-wrap:anywhere">{{ $tin->noi_dung }}
                </div>
                <p style="margin-top:35px;color:#718296">Tác giả: {{ $tin->tacGia?->name ?? 'Lê Gia Phát Water' }}</p>
            </article>
            <aside>
                <div style="background:white;border:1px solid #e4edf5;border-radius:12px;padding:22px">
                    <h3 style="color:#19344b">Tin liên quan</h3>@forelse($lienQuan as $bai)
                        <div style="border-top:1px solid #edf1f5;padding:15px 0"><a style="color:#075b98;font-weight:600"
                                href="{{ route('tin-tuc.show', $bai->slug) }}">{{ $bai->tieu_de }}</a>
                            <div style="color:#718296;font-size:13px">{{ $bai->ngay_dang?->format('d/m/Y') }}</div>
                    </div>@empty<p>Chưa có bài liên quan.</p>@endforelse
                </div>
            </aside>
            <button onclick="window.history.back()" class="btn btn-outline-primary">Quay lại</button>
        </div>
    </main>
    <style>
        @media(max-width:760px) {
            .tin-detail-grid {
                grid-template-columns: 1fr !important
            }
        }
</style>@endsection