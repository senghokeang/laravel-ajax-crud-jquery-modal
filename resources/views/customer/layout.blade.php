<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ env('APP_NAME') }}</title>
    <style>
        form .required label:after {
            content: " *";
            color: red;
            font-weight: bold;
        }

        .loading {
            background: lightgoldenrodyellow url('processing.gif') no-repeat center 65%;
            height: 80px;
            width: 100px;
            position: fixed;
            border-radius: 4px;
            left: 50%;
            top: 50%;
            margin: -40px 0 0 -50px;
            z-index: 2000;
            display: none;
        }
    </style>
    @vite('resources/js/app.js')
</head>

<body style="display: none;">
    <div class="loading"></div>
    <div class="modal fade" id="form_modal" tabindex="-1" aria-hidden="false" data-bs-keyboard="false"
        data-bs-backdrop="static" data-bs-focus="false">
        <div class="modal-dialog modal-lg">
            <div class="modal-content"></div>
        </div>
    </div>
    <div class="fade modal" tabindex="-1" id="alert_modal" aria-hidden="false" data-bs-focus="false">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Alert</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Ok</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <div class="fade modal" tabindex="-1" id="confirm-delete" aria-hidden="false" data-bs-focus="false">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Confirm Delete</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Are you sure want to delete?</p>
                </div>
                <div class="modal-footer">
                    <form id="frm_delete" action="{{ url('/delete') }}" method="post"
                        style="padding-bottom: 0px;margin-bottom: 0px;">
                        @method('DELETE')
                        @csrf
                        <input type="hidden" name="delete_id" id="delete_id" />
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger" data-bs-dismiss="modal">Delete</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <nav class="navbar navbar-expand-md navbar-dark fixed-top bg-success">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="{{ url('/') }}">Laravel Center</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse"
                aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
        </div>
    </nav>
    <main style="margin-top: 100px;" id="content">
        @include('customer.index')
    </main>
</body>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        $("body").show();

        const formModal = document.getElementById("form_modal");
        const popupModal = new bootstrap.Modal(formModal);;
        if (formModal) {
            formModal.addEventListener("shown.bs.modal", (event) => {
                $("#name").trigger("focus");
            });
            formModal.addEventListener("hide.bs.modal", (event) => {
                document.activeElement?.blur();
            });
        }
        const deleteModal = document.getElementById("confirm-delete");
        if (deleteModal) {
            deleteModal.addEventListener("show.bs.modal", (event) => {
                var data = $(event.relatedTarget).data();
                $("input#delete_id").val(data.recordId);
            });
        }
        $(document).on("click", "a.page-link", function(event) {
            event.preventDefault();
            ajaxLoad($(this).attr("href"));
        });

        $(document).on("submit", "form#frm", function(event) {
            event.preventDefault();
            $(".loading").show();
            var form = $(this);
            var data = new FormData(form[0]);
            var url = form.attr("action");
            $.ajaxSetup({
                headers: {
                    "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
                },
            });
            $.ajax({
                type: "POST",
                url: url,
                data: data,
                cache: false,
                contentType: false,
                processData: false,
                success: function(data) {
                    $(".is-invalid").removeClass("is-invalid");
                    $("span.invalid-feedback").remove();
                    if (!data.success) {
                        for (var control in data.errors) {
                            $("#" + control).addClass("is-invalid");
                            $(
                                "<span class='invalid-feedback'>" +
                                data.errors[control] +
                                "</span>"
                            ).insertAfter($("#" + control));
                        }
                    } else {
                        ajaxLoad(data.redirect_url);
                        popupModal.hide();
                    }
                    $(".loading").hide();
                },
                error: function(xhr, textStatus, errorThrown) {
                    alert("Error: " + errorThrown);
                },
            });
            return false;
        });
        $(document).on("submit", "form#frm_delete", function(event) {
            event.preventDefault();
            $(".loading").show();
            var form = $(this);
            var data = new FormData(form[0]);
            var url = form.attr("action");
            console.log(url);
            $.ajaxSetup({
                headers: {
                    "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
                },
            });
            $.ajax({
                type: "POST",
                url: url,
                data: data,
                cache: false,
                contentType: false,
                processData: false,
                success: function(data) {
                    $("#content").html(data);
                    $(".loading").hide();
                },
                error: function(xhr, textStatus, errorThrown) {
                    alert("Error: " + errorThrown);
                },
            });
            return false;
        });

        window.ajaxLoad = function(filename, content) {
            content = typeof content !== "undefined" ? content : "content";
            $(".loading").show();
            $.ajax({
                type: "GET",
                url: filename,
                contentType: false,
                success: function(data) {
                    $("#" + content).html(data);
                    $(".loading").hide();
                },
                error: function(xhr, status, error) {
                    alert(xhr.responseText);
                },
            });
        };

        window.ajaxPopup = function(filename, show_loading = false) {
            if (show_loading) {
                $(".loading").show();
            }
            $.ajax({
                type: "GET",
                url: filename,
                contentType: false,
                success: function(data) {
                    $("#form_modal .modal-content").html(data);
                    if (show_loading) {
                        $(".loading").hide();
                    }

                    popupModal.show();
                },
                error: function(xhr, status, error) {
                    alert(xhr.responseText);
                },
            });
        };

        window.changeProfile = () => {
            $('#image').click();
        };

        window.validateFile = (event, maxFileSize = 1, validFileExtension = [".jpg", ".jpeg", ".bmp", ".gif",
            ".png",
            ".webp"
        ]) => {
            var file = null;
            var files = event.files;
            if (files && files.length > 0) {
                const alert = document.getElementById("alert_modal");
                const modal = new bootstrap.Modal(alert);
                var filesize = ((files[0].size / 1024) / 1024).toFixed(4); // MB
                if (filesize <= maxFileSize) {
                    var blnValid = false;
                    for (var j = 0; j < validFileExtension.length; j++) {
                        var sCurExtension = validFileExtension[j];
                        if (files[0].name.substr(files[0].name.length - sCurExtension.length, sCurExtension
                                .length)
                            .toLowerCase() == sCurExtension.toLowerCase()) {
                            blnValid = true;
                            break;
                        }
                    }

                    files[0].name.substr(files[0].name.length - sCurExtension.length, sCurExtension.length)
                    var fileName = files[0].name.substr(0, files[0].name.length - sCurExtension.length)
                        .trim();
                    fileName = fileName.replace(/[^a-zA-Z0-9-_\s]/g, '');

                    if (fileName != files[0].name.substr(0, files[0].name.length - sCurExtension.length)) {
                        $('.modal-body p', alert).text(
                            "Invalid filename. Filename only allow alphanumeric chatacters.");
                        modal.show();
                        event.value = '';
                    } else if (blnValid) {
                        file = files[0];
                    } else {
                        $('.modal-body p', alert).text(files[0].name +
                            " is invalid, allowed extensions are:" +
                            validFileExtension.join(", "));
                        modal.show();
                        event.value = '';
                    }
                } else {
                    if (maxFileSize < 1) {
                        $('.modal-body p', alert).text("Maximum file size is " + (maxFileSize * 1000)
                            .toString() + "KB.");
                        modal.show();
                        event.value = '';
                    } else {
                        $('.modal-body p', alert).text("Maximum file size is " + maxFileSize.toString() +
                            "MB.");
                        modal.show();
                        event.value = '';
                    }
                }
            }
            return file;
        };

        window.removeProfile = () => {
            $('#img_preview').attr('src', 'default.png');
            $("#is_deleted_image").val(1);
        };

        $(document).on("change", "#image", function(event) {
            if ($(this).val() != '') {
                var selectedFile = validateFile(this, 1, [".jpg", ".jpeg", ".bmp", ".gif", ".png",
                    ".webp"
                ]);
                if (selectedFile) {
                    var reader = new FileReader();
                    reader.onload = function(e) {
                        $('#img_preview').attr('src', e.target.result);
                    }
                    reader.readAsDataURL(selectedFile);
                }
            }
        });

        $(document).on("submit", "form#search_form", function(event) {
            event.preventDefault();
            const form = event.target;
            const formData = new FormData(form);
            const queryString = new URLSearchParams(formData).toString();
            const url = form.getAttribute("action") + "?" + queryString;
            ajaxLoad(url);
        });
    });
</script>

</html>
