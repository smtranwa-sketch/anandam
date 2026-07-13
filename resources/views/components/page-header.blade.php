<!-- Page Header Start -->
<div class="page_title_heading">
    <h1 class="page_title">{{ $attributes["page_title"]??"Page Title Heading" }}</h1>
    <div class="breadcrumbs">
        <ul class="p-0">
            <li><a href="{{ url("/") }}">Home</a></li>
            <li><a href="{{ $attributes["page_title"]??"Page Name" }}">{{ $attributes["page_title"]??"Page Name" }}</a></li>
        </ul>
    </div>
</div>
<!-- Page Header End -->