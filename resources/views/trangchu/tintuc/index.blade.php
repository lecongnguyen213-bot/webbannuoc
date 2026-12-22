@extends('layouts.trangchu')

@section('title', 'Tin tức - Lê Gia Phát Water')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/tintuc.css') }}">
@endpush

@section('content')

    <div class="tintuc">

        {{-- Tieu de --}}
        <header class="ttuc-tieude">

            <nav class="ttuc-duongdan" aria-label="Đường dẫn">

                <a href="{{ route('trang-chu') }}">
                    Trang chủ
                </a>

                <span aria-hidden="true">/</span>

                <span aria-current="page">Tin tức</span>

            </nav>

            <h1>Tin tức &amp; Kiến thức nước uống</h1>

            <p>
                Cập nhật thông tin, kiến thức và hoạt động mới nhất.
            </p>

        </header>

        {{-- Tim kiem va loc danh muc --}}
        <form class="ttuc-boloc" method="GET" action="{{ route('tin-tuc.index') }}">

            {{-- Tim kiem --}}
            <div class="ttuc-truong">

                <label for="tintuc-timkiem">
                    Tìm bài viết
                </label>

                <input type="search" name="q" id="tintuc-timkiem" value="{{ request('q') }}"
                    placeholder="Nhập từ khóa tìm kiếm...">

            </div>

            {{-- Loc danh muc --}}
            <div class="ttuc-truong">

                <label for="tintuc-danhmuc">
                    Danh mục
                </label>

                <select name="danh_muc" id="tintuc-danhmuc">

                    <option value="">
                        Tất cả danh mục
                    </option>

                    @foreach($danhMuc as $dm)

                        <option value="{{ $dm->slug }}" @selected(request('danh_muc') == $dm->slug)>
                            {{ $dm->ten_danh_muc }}
                        </option>

                    @endforeach

                </select>

            </div>

            <button type="submit" class="ttuc-nut">
                Tìm kiếm
            </button>

        </form>

        {{-- So luong ket qua --}}
        <div class="ttuc-ketqua">

            <span>
                {{ $baiViet->total() }} bài viết
            </span>

            @if(request()->filled('q') || request()->filled('danh_muc'))

                <a href="{{ route('tin-tuc.index') }}">
                    Xóa bộ lọc
                </a>

            @endif

        </div>

        {{-- Danh sach bai viet --}}
        <div class="ttuc-danhsach">

            @forelse($baiViet as $tin)

                    <article class="ttuc-the">

                        {{-- Anh dai dien --}}
                        <a class="ttuc-anh" href="{{ route('tin-tuc.show', $tin->slug) }}" aria-label="Đọc bài {{ $tin->tieu_de }}">

                            @if($tin->anh_dai_dien)

                                <img src="{{ asset('storage/' . $tin->anh_dai_dien) }}" alt="{{ $tin->anh_alt ?: $tin->tieu_de }}"
                                    loading="lazy">

                            @else

                                <span class="ttuc-khonganh" aria-hidden="true">
                                    💧
                                </span>

                            @endif

                            {{-- Bai viet noi bat --}}
                            @if($tin->noi_bat)

                                <span class="ttuc-noibat">
                                    ★ Nổi bật
                                </span>

                            @endif

                        </a>

                        {{-- Noi dung bai viet --}}
                        <div class="ttuc-noidungthe">

                            <div class="ttuc-thongtin">

                                @if($tin->danhMuc)

                                    <span class="ttuc-danhmuc">

                                        {{ $tin->danhMuc->ten_danh_muc }}

                                    </span>

                                @endif

                                <time datetime="{{ $tin->ngay_dang?->format('Y-m-d') }}">

                                    {{ $tin->ngay_dang?->format('d/m/Y') }}

                                </time>

                            </div>

                            {{-- Tieu de bai viet --}}
                            <h2>

                                <a href="{{ route('tin-tuc.show', $tin->slug) }}">

                                    {{ $tin->tieu_de }}

                                </a>

                            </h2>

                            {{-- Tom tat --}}
                            <p>

                                {{ \Illuminate\Support\Str::limit(
                    $tin->tom_tat ?: $tin->noi_dung,
                    145
                ) }}

                            </p>

                            <a class="ttuc-doctiep" href="{{ route('tin-tuc.show', $tin->slug) }}">

                                Đọc tiếp

                                <span aria-hidden="true">→</span>

                            </a>

                        </div>

                    </article>

            @empty

                {{-- Khong co bai viet --}}
                <div class="ttuc-rong">

                    <span aria-hidden="true">📰</span>

                    <h2>Chưa có bài viết phù hợp</h2>

                    <p>
                        Hãy thử từ khóa khác hoặc chọn lại danh mục.
                    </p>

                    <a class="ttuc-nut" href="{{ route('tin-tuc.index') }}">

                        Xem tất cả tin tức

                    </a>

                </div>

            @endforelse

        </div>

        {{-- Phan trang --}}
        <div class="ttuc-phantrang">

            {{ $baiViet->links('pagination::bootstrap-4') }}

        </div>

    </div>

@endsection