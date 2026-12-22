@extends('layouts.trangchu')

@section('title', ($tin->meta_title ?: $tin->tieu_de) . ' - Lê Gia Phát Water')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/tintuc.css') }}">
@endpush

@section('content')

    <div class="tintuc">

        {{-- Duong dan --}}
        <nav class="ttuc-duongdan ttuc-duongdanchitiet" aria-label="Đường dẫn">

            <a href="{{ route('trang-chu') }}">
                Trang chủ
            </a>

            <span aria-hidden="true">/</span>

            <a href="{{ route('tin-tuc.index') }}">
                Tin tức
            </a>

            @if($tin->danhMuc)

                    <span aria-hidden="true">/</span>

                    <a href="{{ route('tin-tuc.index', [
                    'danh_muc' => $tin->danhMuc->slug
                ]) }}">

                        {{ $tin->danhMuc->ten_danh_muc }}

                    </a>

            @endif

        </nav>

        <div class="ttuc-chitiet">

            {{-- Cot trai: Noi dung bai viet --}}
            <article class="ttuc-baiviet">

                {{-- Tieu de va thong tin bai viet --}}
                <header class="ttuc-daubaiviet">

                    <div class="ttuc-thongtin">

                        @if($tin->danhMuc)

                            <span class="ttuc-danhmuc">

                                {{ $tin->danhMuc->ten_danh_muc }}

                            </span>

                        @endif

                        <time datetime="{{ $tin->ngay_dang?->format('Y-m-d') }}">

                            {{ $tin->ngay_dang?->format('d/m/Y') }}

                        </time>

                        <span>

                            · {{ number_format($tin->luot_xem) }} lượt xem

                        </span>

                    </div>

                    {{-- Tieu de --}}
                    <h1>

                        {{ $tin->tieu_de }}

                    </h1>

                    {{-- Tom tat --}}
                    @if($tin->tom_tat)

                        <p class="ttuc-tomtat">

                            {{ $tin->tom_tat }}

                        </p>

                    @endif

                </header>

                {{-- Anh dai dien --}}
                @if($tin->anh_dai_dien)

                    <img class="ttuc-anhbaiviet" src="{{ asset('storage/' . $tin->anh_dai_dien) }}"
                        alt="{{ $tin->anh_alt ?: $tin->tieu_de }}">

                @endif

                {{-- Noi dung bai viet --}}
                <div class="ttuc-noidungbaiviet">{{ $tin->noi_dung }}</div>

                {{-- Tac gia --}}
                <div class="ttuc-tacgia">

                    <strong>Tác giả:</strong>

                    {{ $tin->tacGia?->name ?? 'Lê Gia Phát Water' }}

                </div>

                {{-- Quay lai --}}
                <button type="button" class="ttuc-nut ttuc-quaylai" onclick="window.history.back()">

                    ← Quay lại

                </button>

            </article>

            {{-- Cot phai: Tin lien quan --}}
            <aside class="ttuc-lienquan">

                <h2>Tin liên quan</h2>

                @forelse($lienQuan as $bai)

                    <a class="ttuc-tinlienquan" href="{{ route('tin-tuc.show', $bai->slug) }}">

                        {{-- Anh thu nho --}}
                        <div class="ttuc-anhnho">

                            @if($bai->anh_dai_dien)

                                <img src="{{ asset('storage/' . $bai->anh_dai_dien) }}" alt="{{ $bai->anh_alt ?: $bai->tieu_de }}"
                                    loading="lazy">

                            @else

                                <span aria-hidden="true">💧</span>

                            @endif

                        </div>

                        {{-- Thong tin tin lien quan --}}
                        <div class="ttuc-thongtinlienquan">

                            <h3>

                                {{ $bai->tieu_de }}

                            </h3>

                            <time datetime="{{ $bai->ngay_dang?->format('Y-m-d') }}">

                                {{ $bai->ngay_dang?->format('d/m/Y') }}

                            </time>

                        </div>

                    </a>

                @empty

                    <p class="ttuc-chu-mo">

                        Chưa có bài liên quan.

                    </p>

                @endforelse

                <a class="ttuc-doctiep ttuc-tatca" href="{{ route('tin-tuc.index') }}">

                    Tất cả tin tức

                    <span aria-hidden="true">→</span>

                </a>

            </aside>

        </div>

    </div>

@endsection