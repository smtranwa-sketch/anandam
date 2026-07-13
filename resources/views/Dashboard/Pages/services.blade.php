@extends('layouts.dashboardLayout')
@section('title', 'Services')
@section('content')

    <x-content-div heading="Manage Services">
        <x-card-element header="Add Services">
            <x-form-element method="POST" enctype="multipart/form-data" id="submitForm" action="javascript:">
                <x-input type="hidden" name="id" id="id" value=""></x-input>
                <x-input type="hidden" name="action" id="action" value="insert"></x-input>

                <x-input-with-label-element id="image" label="Upload Service Image" name="image" type="file" accept="image/*"
                    required></x-input-with-label-element>
                <x-input-with-label-element id="title" label="Service Name"
                    name="title"></x-input-with-label-element>
                    <x-input-with-label-element id="short_description" label="Short Description"
                    name="short_description"></x-input-with-label-element>

                    <x-text-area-with-label  id="description" label="Description"
                    name="description"></x-text-area-with-label>
                    <x-input-with-label-element id="meta_title" label="Meta Title"
                    name="meta_title"></x-input-with-label-element>
                    <x-input-with-label-element id="meta_keyword" label="Meta Keyword"
                    name="meta_keyword"></x-input-with-label-element>
                     <x-input-with-label-element id="meta_description" label="Meta_description"
                    name="meta_description"></x-input-with-label-element>

                <x-select-with-label id="slide_status" name="slide_status" label="Select Services Status" required="true">
                    <option value="live">Live</option>
                    <option value="disabled">Disabled</option>
                </x-select-with-label>
                <x-input-with-label-element id="slide_sorting" label="Services Sorting" type="numeric"
                name="slide_sorting"></x-input-with-label-element>

                <x-form-buttons></x-form-buttons>
            </x-form-element>

        </x-card-element>

        <x-card-element header="Services Data">
            <x-data-table>

            </x-data-table>
        </x-card-element>
    </x-content-div>
@endsection

@section('script')
    <script type="text/javascript">
        let site_url = '{{ url('/') }}';
        let table = "";
        $(function() {
            $('#description').summernote({
                placeholder: 'ElementText',
                tabsize: 2,
                height: 100
            });

            table = $('.data-table').DataTable({
                processing: true,
                serverSide: true,
                "scrollX": true,
                ajax: {
                    url: "{{ route('servicesData') }}",
                    type: 'POST',
                    data: {
                        '_token': '{{ csrf_token() }}'
                    }
                },
                columns: [{
                        data: "DT_RowIndex",
                        orderable: false,
                        searchable: false,
                        title: "Sr.No."
                    },
                    {
                        data: '{{ \App\Models\ServicesModel::ID }}',
                        name: '{{ \App\Models\ServicesModel::ID }}',
                        title: 'Id',
                        visible: false
                    },
                    {
                        data: '{{ \App\Models\ServicesModel::IMAGE }}',
                        render: function(data, type, row) {
                            let image = '';
                            if (data) {
                                image = '<img alt="Image Link" src="' + site_url + data +
                                    '" class="img-thumbnail">'
                            }
                            return image;
                        },
                        orderable: false,
                        searchable: false,
                        title: "Service Image"
                    },
                    {
                        data: '{{ \App\Models\ServicesModel::TITLE }}',
                        name: '{{ \App\Models\ServicesModel::TITLE }}',
                        title: 'Title'
                    },
                    {
                        data: '{{ \App\Models\ServicesModel::SHORT_DESCRIPTION }}',
                        name: '{{ \App\Models\ServicesModel::SHORT_DESCRIPTION }}',
                        title: 'Short Description'
                    },
                    {
                        data: '{{ \App\Models\ServicesModel::DESCRIPTION }}',
                        name: '{{ \App\Models\ServicesModel::DESCRIPTION }}',
                        title: 'Description'
                    },
                    {
                        data: '{{ \App\Models\ServicesModel::META_TITLE }}',
                        name: '{{ \App\Models\ServicesModel::META_TITLE }}',
                        title: 'Meta Title'
                    },{
                        data: '{{ \App\Models\ServicesModel::META_KEYWORD }}',
                        name: '{{ \App\Models\ServicesModel::META_KEYWORD }}',
                        title: 'Meta keyword'
                    },{
                        data: '{{ \App\Models\ServicesModel::META_DESCRIPTION }}',
                        name: '{{ \App\Models\ServicesModel::META_DESCRIPTION }}',
                        title: 'Meta Description'
                    },
                    {
                        data: '{{ \App\Models\ServicesModel::SLIDE_STATUS }}',
                        name: '{{ \App\Models\ServicesModel::SLIDE_STATUS }}',
                        title: 'Services Status'
                    },
                    {
                        data: '{{ \App\Models\ServicesModel::SLIDE_SORTING }}',
                        name: '{{ \App\Models\ServicesModel::SLIDE_SORTING }}',
                        title: 'Services Sorting'
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false,
                        title: 'Action'
                    },
                ],
                order: [
                    [1, "desc"]
                ]
            });

        });
        $(document).on("click", ".edit", function() {
            let row = $.parseJSON(atob($(this).data("row")));
            if (row['id']) {
                $("#id").val(row['id']);
                $("#image").attr("required",false);
                $("#title").val(row['title']);
                $("#description").summernote('code', row['description']);
                $("#short_description").val(row['short_description']);
                $("#meta_title").val(row['meta_title']);
                $("#meta_keyword").val(row['meta_keyword']);
                $("#meta_description").val(row['meta_description']);
                $("#slide_status").val(row['slide_status']);
                $("#slide_sorting").val(row['slide_sorting']);
                $("#action").val("update");

                scrollToDiv();
            } else {
                errorMessage("Something went wrong. Code 101");
            }
        });


        function Disable(id) {
            changeAction(id, "disable", "This item will be disabled!", "Yes, disable it!");
        }

        function Enable(id) {
            changeAction(id, "enable", "This item will be enabled!", "Yes, enable it!");
        }

        function changeAction(id, action, text, confirmButtonText) {
            if (id) {
                Swal.fire({
                    title: 'Are you sure?',
                    text: text,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: confirmButtonText
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            type: 'POST',
                            url: '{{ route('saveServices') }}',
                            data: {
                                id: id,
                                action: action,
                                '_token': '{{ csrf_token() }}'
                            },
                            success: function(response) {
                                if (response.status) {
                                    successMessage(response.message, true);
                                    table.ajax.reload();
                                } else {
                                    errorMessage(response.message);
                                }
                            },
                            failure: function(response) {
                                errorMessage(response.message);
                            }
                        });
                    }
                });
            } else {
                errorMessage("Something went wrong. Code 102");
            }
        }


        $(document).ready(function() {
            $("#submitForm").on("submit", function() {
                var form = new FormData(this);
                $.ajax({
                    type: 'POST',
                    url: '{{ route('saveServices') }}',
                    data: form,
                    cache: false,
                    contentType: false,
                    processData: false,
                    success: function(response) {
                        if (response.status) {
                            successMessage(response.message, "reload");
                        } else {
                            errorMessage(response.message);
                        }

                    },
                    failure: function(response) {
                        errorMessage(response.message);
                    }
                });
            });
        });
    </script>
    @include('Dashboard.include.dataTablesScript')
    @include('Dashboard.include.summernoteScript')
@endsection
