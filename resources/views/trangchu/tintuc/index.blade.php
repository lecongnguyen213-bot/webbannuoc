@extends('layouts.trangchu')
@section('title', 'Tin tức - Lê Gia Phát Water')
@section('content')
    <main class="container" style="padding:42px 0 70px">
        <div style="margin-bottom:28px">
            <h1 style="font-size:34px;color:#075b98">Tin tức & Kiến thức nước uống</h1>
            <p style="color:#718296">Cập nhật thông tin, kiến thức và hoạt động mới nhất.</p>
        </div>
        <form method="GET" style="display:flex;flex-wrap:wrap;gap:12px;margin-bottom:30px"><input name="q"
                value="{{ request('q') }}" placeholder="Tìm bài viết..."
                style="flex:1;min-width:200px;padding:12px;border:1px solid #ddd;border-radius:8px"><select name="danh_muc"
                style="padding:12px;border:1px solid #ddd;border-radius:8px">
                <option value="">Tất cả danh mục</option>@foreach($danhMuc as $dm)
                    <option value="{{ $dm->slug }}" @selected(request('danh_muc') == $dm->slug)>{{ $dm->ten_danh_muc }}</option>
                @endforeach
            </select><button style="background:#087ac4;color:white;border:0;border-radius:8px;padding:12px 24px">Tìm
                kiếm</button></form>
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(270px,1fr));gap:24px">
            @forelse($baiViet as $tin)
                <article style="background:white;border:1px solid #e4edf5;border-radius:12px;overflow:hidden"><a
                        href="{{ route('tin-tuc.show', $tin->slug) }}">@if($tin->anh_dai_dien)<img
                            src="{{ asset('storage/' . $tin->anh_dai_dien) }}" alt="{{ $tin->anh_alt ?: $tin->tieu_de }}"
                        style="width:100%;height:200px;object-fit:cover">@else<div style="height:200px;background:#e9f3fb">
                            </div>@endif</a>
                    <div style="padding:20px"><small style="color:#087ac4">{{ $tin->danhMuc?->ten_danh_muc }} ·
                            {{ $tin->ngay_dang?->format('d/m/Y') }}</small>
                        <h2 style="font-size:21px;margin:12px 0"><a href="{{ route('tin-tuc.show', $tin->slug) }}"
                                style="color:#19344b">{{ $tin->tieu_de }}</a></h2>
                        <p style="color:#718296">{{ \Illuminate\Support\Str::limit($tin->tom_tat ?: $tin->noi_dung, 145) }}</p><a
                            href="{{ route('tin-tuc.show', $tin->slug) }}" style="color:#087ac4">Đọc tiếp →</a>
                    </div>
            </article>@empty<p>Chưa có bài viết phù hợp.</p>@endforelse
        </div>
        <div style="margin-top:30px">{{ $baiViet->links() }}</div>
</main>@endsection