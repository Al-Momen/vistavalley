@extends('admin.layouts.app')
@section('panel')
    <div class="row">
        <div class="col-xl-12 col-lg-12 col-md-12 mb-30">
            <div class="card">
                <div class="card-body">
                    <div class="row gy">
                        <form action="{{ route('admin.villa.update', $villa->id) }}" method="post"
                            enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <div class="image-upload">
                                            <div class="thumb">
                                                <div class="avatar-preview">
                                                    <div class="profilePicPreview"
                                                        style="background-image: url({{ getImage(getFilePath('villa') . '/' . $villa->main_image) }})">
                                                        <button type="button" class="remove-image"><i
                                                                class="fa fa-times"></i></button>
                                                    </div>
                                                </div>
                                                <div class="avatar-edit">
                                                    <input type="file" class="profilePicUpload" name="main_image"
                                                        id="profilePicUpload1" accept=".png, .jpg, .jpeg">
                                                    <label for="profilePicUpload1"
                                                        class="btn bg--primary text-white">@lang('Upload Image')</label>
                                                    <small class="mt-2">@lang('Recommended Size'):
                                                        <b>{{ getFileSize('villa') }}</b> px.</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-8">
                                    <div class="row">
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label class="mb-2 form--label" for="name">@lang('Name')</label>
                                                <input type="text" id="name" name="name" class="form-control"
                                                    placeholder="@lang('Enter Villa Name')" value="{{ $villa->name }}" required>
                                            </div>
                                        </div>
                                        <div class="col-lg-8">
                                            <div class="form-group">
                                                <label class="mb-2 form--label" for="title">@lang('Title')</label>
                                                <input type="text" id="title" name="title" class="form-control"
                                                    placeholder="@lang('Enter Villa Title')" value="{{ $villa->title }}" required>
                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <div class="form-group">
                                                <label class="mb-2 form--label" for="title">@lang('Category')</label>
                                                <select id="status" name="category_id" class="form-control">
                                                    <option>@lang('Select Your Category')</option>
                                                    @foreach ($categories ?? [] as $item)
                                                        <option
                                                            value="{{ $item->id }}" {{ $item->id == $villa->category_id ? 'selected' : '' }}>
                                                            {{ __($item->name) }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label for="squareSize">@lang('Square Size')</label>
                                                <input type="number" id="squareSize" name="square_size" step="any"
                                                    placeholder="@lang('Enter Villa Square Size')" class="form-control"
                                                    value="{{ $villa->square_size }}" required>
                                            </div>
                                        </div>

                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label class="form--label">@lang('Person Capability')</label>
                                                <input type="text" step="any" name="person_capability"
                                                    class="form-control" placeholder="@lang('Ex: 10-12 Persons')"
                                                    value="{{ $villa->person_capability }}" required>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label class="form--label">@lang('Bedroom')</label>
                                                <input type="number" step="any" name="bedroom" class="form-control"
                                                    placeholder="@lang('Total Bedroom')" value="{{ $villa->bedroom }}"
                                                    required>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label class="form--label">@lang('Bathroom')</label>
                                                <input type="number" step="any" name="bathroom" class="form-control"
                                                    placeholder="@lang('Total Bathroom')" value="{{ $villa->bathroom }}"
                                                    required>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label class="form--label">@lang('Price')</label>
                                                <div class="input-group">
                                                    <input type="text" class="form-control"
                                                        placeholder="@lang('Total Price')" name="price"
                                                        aria-label="price" aria-describedby="basic-addon2"
                                                        value="{{ $villa->price }}" required>
                                                    <span class="input-group-text"
                                                        id="basic-addon2">{{ gs()->cur_text }}</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label for="discount">@lang('Discount')</label>
                                                <input type="number" id="discount" name="discount" step="any"
                                                    min="0" max="99.99" placeholder="@lang('Ex: 2%')"
                                                    class="form-control" value="{{ $villa->discount }}" >
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <div class="text-end">
                                            <button type="button" class="btn btn--primary btn--sm addHighlights">
                                                <i class="fa fa-plus"></i> @lang('Add New')
                                            </button>
                                        </div>
                                        <div class="row">
                                            <div class="col-sm-12 my-2">
                                                <div class="file-upload">
                                                    <label class="form-label">@lang('Features Text')</label>
                                                    <input type="text" name="features_text[]" id="highlights"
                                                        class="form-control form--control mb-0" required
                                                        value="{{ $villa->features[0] }}"
                                                        placeholder="@lang('Features Text')" />
                                                </div>
                                            </div>
                                        </div>
                                        <div id="fileFeatureUploadsContainer">
                                            @php
                                                $features = $villa->features;
                                                unset($features[0]);
                                            @endphp
                                            @foreach ($features as $index => $item)
                                                <div class="row elements">
                                                    <div class="col-sm-12 my-2">
                                                        <div class="file-upload input-group">
                                                            <input type="text"
                                                                name="features_text[{{ $index }}]"
                                                                class="form-control form--control"
                                                                placeholder="@lang('Features Text')"
                                                                value="{{ $item }}" required />
                                                            <button
                                                                class="input-group-text btn--danger remove-btn border-0"><i
                                                                    class="las la-times"></i></button>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>


                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <div class="text-end">
                                            <button type="button" class="btn btn--primary btn--sm addFeatures">
                                                <i class="fa fa-plus"></i> @lang('Add New')
                                            </button>
                                        </div>

                                        <div class="row my-2">
                                            <div class="col-sm-4">
                                                <div class="file-upload">
                                                    <label class="form-label"
                                                        for="amenities_0_icon">@lang('Amenities Icon')</label>
                                                    <div class="file-upload input-group">
                                                        <input type="text" name="amenities[0][icon]"
                                                            id="amenities_0_icon"
                                                            class="form-control form--control iconPicker icon"
                                                            value="{{ $villa->amenities[0]->icon }}"
                                                            placeholder="@lang('Amenities Icon')" required>
                                                        <span class="input-group-text input-group-addon"
                                                            data-icon="las la-home">@php echo $villa->amenities[0]->icon;@endphp</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-sm-8">
                                                <div class="file-upload">
                                                    <label class="form-label"
                                                        for="amenities_0_text">@lang('Amenities Text')</label>
                                                    <input type="text" name="amenities[0][text]"
                                                        value="{{ $villa->amenities[0]->text }}" id="amenities_0_text"
                                                        class="form-control form--control mb-0" required
                                                        placeholder="@lang('Amenities Text')" />
                                                </div>
                                            </div>
                                        </div>
                                        <div id="fileUploadFeatures">
                                            @php
                                                $amenities = $villa->amenities;
                                                unset($amenities[0]);
                                            @endphp
                                            @foreach ($amenities as $index => $item)
                                                <div class="row elements">
                                                    <div class="col-sm-4 my-2">
                                                        <div class="file-upload input-group">
                                                            <input type="text"
                                                                name="amenities[{{ $index }}][icon]"
                                                                id="inputIcon" value="{{ $item->icon ?? '' }}"
                                                                class="form-control form--control iconPicker icon"
                                                                placeholder="@lang('Amenities Icon')" required>
                                                            <span class="input-group-text input-group-addon"
                                                                data-icon="">@php echo $item->icon;@endphp
                                                            </span>
                                                        </div>
                                                    </div>

                                                    <div class="col-sm-8 my-2">
                                                        <div class="file-upload input-group">
                                                            <input type="text"
                                                                name="amenities[{{ $index }}][text]"
                                                                class="form-control form--control"
                                                                value="{{ $item->text ?? '' }}"
                                                                placeholder="@lang('Amenities Text')" required />
                                                            <button
                                                                class="input-group-text btn--danger remove-btn border-0"><i
                                                                    class="las la-times"></i></button>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <label class="mb-2 form--label">@lang('Description')</label>
                                        <textarea name="description" class="trumEdit1" placeholder="@lang('Description Villa')">{{ $villa->description }}</textarea>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-lg-12 mb-3">
                                    <div class="form-group">
                                        <div class="container card">
                                            <div class="file-form" id="dropSection">
                                                <input id="fileInput" type="file" name="images[]" multiple
                                                    accept="image/*">
                                                <label class="drop-content" for="fileInput">
                                                    @lang('Drop files to attach, or click to select')
                                                </label>
                                            </div>
                                            <div class="card previewCard">
                                                <div id="uploadedImage">
                                                    @foreach ($villa->villa_images as $index => $item)
                                                        <div class="image-content" data-file="{{ $item->image }}">
                                                            <div class="image-wrapper">
                                                                <img alt="{{ $item->image }}"
                                                                    src="{{ getImage(getFilePath('villa') . '/' . $item->image) }}">
                                                                @if ($index != 0)
                                                                    <span class="remove-btn confirmationBtn"
                                                                        data-id="{{ $item->id }}"
                                                                        data-question="@lang('Are you sure to delete this image?')"
                                                                        data-action="{{ route('admin.villa.delete.image', $item->id) }}">
                                                                        <i class="fa-regular fa-circle-xmark"></i>
                                                                    </span>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-12 text-end mt-3">
                                <button type="submit" class="btn btn--primary">@lang('Update')</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <x-confirmation-modal></x-confirmation-modal>
@endsection

@push('style')
    <style>
        .ck.ck-editor__main>.ck-editor__editable {
            height: 250px;
        }
    </style>

    <style>
        ::-webkit-scrollbar {
            width: .5rem;
        }

        ::-webkit-scrollbar-track {
            background: #bdc3c7;
            border-radius: .75rem;
        }

        ::-webkit-scrollbar-thumb {
            background: #34495e;
            border-radius: .75rem;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #2c3e50;
        }

        .container {
            max-width: 100%;
            margin: auto;
            padding: 1.25rem;
            border-radius: 10px;
            background: #ecf0f1;
        }

        .file-form {

            position: relative;
            padding: 2.5rem;
            border: 2px dashed blue;
            height: 150px;
        }

        .file-form:hover {
            border-color: var(--primary);
        }

        .file-form.highlight {
            border-color: green;
        }

        .drop-content {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            cursor: pointer;
            text-align: center;
            font-weight: bold;
            color: #34495e;
        }

        .previewCard {
            margin-top: 20px;
        }

        #fileInput {
            display: none;
        }

        #uploadedImage {
            max-height: 750px;
            overflow-y: auto;
            display: flex;
            flex-wrap: wrap;
            padding: 10px;
        }

        .d-none {
            display: none !important;
        }

        #executeBtn {
            background-color: #34495e;
        }

        #executeBtn:hover {
            background-color: #2c3e50;
        }

        #executeBtn:active {
            background-color: #2c3e50;
            transform: scale(1.1);
        }


        #clearAllBtn {
            color: #ecf0f1;
            background-color: #e74c3c;
        }

        #clearAllBtn:active {
            background-color: #c0392b;
            transform: scale(1.1);
        }

        #clearAllBtn:hover {
            background-color: #c0392b;
        }

        .image-content {
            cursor: pointer;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: space-between;
            border: 1px dashed #bdc3c7;
            border-radius: .25rem;
            margin: .70rem;
            padding: .25rem;
        }

        .image-wrapper {
            position: relative;
            width: 150px;
            height: 150px;

            img {
                object-fit: cover;
                height: 100%;
                width: 100%;
                transition: 1s;
            }
        }

        .image-wrapper:hover img {
            filter: blur(2px);
        }

        .image-wrapper span {
            display: none;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            color: white;
            font-weight: bold;
            font-size: 15px;
            background: red;
            padding: 10px;
            border-radius: 20%;
            line-height: 10px;
        }

        .image-wrapper:hover span {
            display: block;
        }


        .title {
            text-align: center;
            margin-top: 4rem;
            color: #34495e;
        }

        @media only screen and (max-width: 620px) {


            #uploadedImage {
                justify-content: center;
            }
        }
    </style>
@endpush

@push('style-lib')
    <link href="{{ asset('assets/admin/css/fontawesome-iconpicker.min.css') }}" rel="stylesheet">
@endpush

@push('script-lib')
    <script src="{{ asset('assets/admin/js/fontawesome-iconpicker.js') }}"></script>
@endpush


@push('script')
    <script>
        (function($) {
            "use strict";

            var fileAdded = 0;
            $('.addHighlights').on('click', function() {
                if (fileAdded >= 20) {
                    notify('error', 'You\'ve added maximum number of file');
                    return false;
                }
                fileAdded++;
                $("#fileFeatureUploadsContainer").append(`
                <div class="row elements">
                    <div class="col-sm-12 my-2">
                        <div class="file-upload input-group">
                            <input type="text" name="features_text[]" class="form-control form--control"
                                placeholder="@lang('Features Text')" required />
                                <button class="input-group-text btn--danger remove-btn border-0"><i class="las la-times"></i></button>
                        </div>
                    </div>
                </div>
            `)
            });
            $(document).on('click', '.remove-btn', function() {
                fileAdded--;
                $(this).closest('.elements').remove();
            });

        })(jQuery);
    </script>

    <script>
        (function($) {
            "use strict";

            var fileAdded = {{ count($villa->amenities) }};
            $('.addFeatures').on('click', function() {
                if (fileAdded >= 20) {
                    notify('error', 'You\'ve added maximum number of file');
                    return false;
                }
                fileAdded++;
                $("#fileUploadFeatures").append(`
                <div class="row elements">
                    <div class="col-sm-4 my-2">
                        <div class="file-upload input-group">
                            <input type="text" name="amenities[${fileAdded}][icon]" id="inputIcon"
                                class="form-control form--control iconPicker icon" placeholder="@lang('Amenities Icon')" required>
                            <span class="input-group-text input-group-addon" data-icon="las la-home"></span>
                        </div>
                    </div>

                    <div class="col-sm-8 my-2">
                        <div class="file-upload input-group">
                            <input type="text" name="amenities[${fileAdded}][text]" class="form-control form--control"
                                placeholder="@lang('Amenities Text')" required />
                                <button class="input-group-text btn--danger remove-btn border-0"><i class="las la-times"></i></button>
                        </div>
                    </div>
                </div>
            `)
                $('.iconPicker').iconpicker().on('iconpickerSelected', function(e) {
                    $(this).closest('.file-upload').find('.iconpicker-input').val(
                        `<i class="${e.iconpickerValue}"></i>`);
                });
            });
            $(document).on('click', '.remove-btn', function() {
                fileAdded--;
                $(this).closest('.elements').remove();
            });

        })(jQuery);
    </script>

    <script>
        (function($) {
            "use strict"

            $('.iconPicker').iconpicker().on('iconpickerSelected', function(e) {
                $(this).closest('.file-upload').find('.iconpicker-input').val(
                    `<i class="${e.iconpickerValue}"></i>`);
            });
        })(jQuery);
    </script>

    <script>
        (function($) {
            "use strict";

            $(document).ready(function() {
                "use strict";
                if ($(".trumEdit1")[0]) {
                    ClassicEditor
                        .create(document.querySelector('.trumEdit1'))
                        .then(editor => {
                            window.editor = editor;
                        });
                }
            });
        })(jQuery);
    </script>

    <script>
        $(document).ready(function () {
            'user strict';
            
            const dropArea = document.getElementById("dropSection");
            const fileInput = document.getElementById("fileInput");
            const uploadedImages = document.getElementById("uploadedImage");

            let dataTransfer = new DataTransfer();

            function handleFiles(files) {
                [...files].forEach(file => {
                    dataTransfer.items.add(file);
                    previewFile(file);
                });

                fileInput.files = dataTransfer.files;
            }

            function previewFile(file) {
                let reader = new FileReader();
                reader.readAsDataURL(file);
                reader.onloadend = function() {
                    let elem = document.createElement("div");
                    elem.classList.add("image-content");
                    elem.setAttribute("data-file", file.name);
                    elem.innerHTML = `
                        <div class="image-wrapper">
                            <img alt="${file.name}" src="${reader.result}">
                            <span class="remove-btn">
                                <i class="fa-regular fa-circle-xmark"></i>
                            </span>
                        </div>
                    `;
                    uploadedImages.appendChild(elem);
                    uploadedImages.classList.remove('d-none');

                    elem.querySelector(".remove-btn").addEventListener("click", function() {
                        removeFile(file.name, elem);
                    });
                }
            }

            function removeFile(fileName, element) {

                element.remove();

                let updatedFiles = new DataTransfer();
                [...fileInput.files].forEach(file => {
                    if (file.name !== fileName) {
                        updatedFiles.items.add(file);
                    }
                });

                fileInput.files = updatedFiles.files;
                dataTransfer = updatedFiles;

                if (uploadedImages.childElementCount === 0) {
                    uploadedImages.classList.add('d-none');
                }
            }

            function handleDrop(e) {
                e.preventDefault();
                e.stopPropagation();
                let files = e.dataTransfer.files;
                if (files.length > 0) {
                    handleFiles(files);
                }
            }

            function preventDefaults(e) {
                e.preventDefault();
                e.stopPropagation();
            }


            ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
                dropArea.addEventListener(eventName, preventDefaults, false);
                document.body.addEventListener(eventName, preventDefaults, false);
            });

            ['dragenter', 'dragover'].forEach(eventName => {
                dropArea.addEventListener(eventName, () => dropArea.classList.add('highlight'), false);
            });

            ['dragleave', 'drop'].forEach(eventName => {
                dropArea.addEventListener(eventName, () => dropArea.classList.remove('highlight'), false);
            });

            dropArea.addEventListener('drop', handleDrop, false);

            fileInput.addEventListener('change', function() {
                handleFiles(this.files);
            });
        });
    </script>
@endpush
