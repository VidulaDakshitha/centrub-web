
<?php $this->view('includes/header_start.php'); ?>
<!-- extra css start -->
<style>

    .record-list ol {
        counter-reset: li;
        list-style: none;
        font-size: 15px;
        font-family: 'Raleway', sans-serif;
        padding: 0;
        margin-bottom: 4em;
    }
    .record-list a {
        position: relative;
        display: block;
        padding: .4em .4em .4em 2em;
        margin: .5em 0;
        background: #64b0f2 ;
        color: #FFFFFF;
        text-decoration: none;
        -moz-border-radius: .3em;
        -webkit-border-radius: .3em;
        border-radius: 10em;
        transition: all .2s ease-in-out;
        font-weight: bold;
    }
    .record-list a:before {
        content: counter(li);
        counter-increment: li;
        position: absolute;
        left: -1.3em;
        top: 50%;
        margin-top: -1.3em;
        background: #64b0f2;
        height: 2.5em;
        width: 2.5em;
        line-height: 2em;
        border: .3em solid #fff;
        text-align: center;
        font-weight: bold;
        -moz-border-radius: 2em;
        -webkit-border-radius: 2em;
        border-radius: 2em;
        color: #FFF;
    }

    .record-list a:hover {
        background: #d6d4d4;
        text-decoration: none;
        transform: scale(1.1);
        cursor: pointer;
    }
    .record-list .delete-btn:before {
        position: absolute;
        right: -1.3em;
        top: 50%;
        margin-top: -1.3em;
        background: #ff5d48  ;
        height: 2.5em;
        width: 2.5em;
        line-height: 2em;
        border: .3em solid #fff;
        text-align: center;
        font-weight: bold;
        color: #FFF;
    }
    .record-list .fa-edit:before {
        position: absolute;
        right: 0.9em;
        top: 50%;
        margin-top: -1.3em;
        background: #ff792a;
        height: 2.5em;
        width: 2.5em;
        line-height: 2em;
        border: .3em solid #fff;
        text-align: center;
        font-weight: bold;
        color: #FFF;
    }
    .select2-container{
        width: 300px!important;
    }
</style>
<!--Form Wizard-->
<link rel="stylesheet" type="text/css" href="<?= base_url() ?>assets/plugins/jquery.steps/demo/css/jquery.steps.css" />
<link href="<?= base_url() ?>assets/plugins/multiselect/css/multi-select.css"  rel="stylesheet" type="text/css" />


<style>

    .ms-container {
        background: transparent url(<?= base_url()?>assets/plugins/multiselect/img/multiple-arrow.png) no-repeat 50% 50% !important;
        width: 100% !important;
        max-width: 360px !important;
    }
</style>
<!-- extra css end -->
<?php $this->view('includes/header_end.php'); ?>

<!-- ============================================================== -->
<!-- Start right Content here -->
<!-- ============================================================== -->


<div class="content-page">
<!-- Start content -->
<div class="content">
<div class="container">

<div class="row">
    <div class="col-xs-12">
        <div class="page-title-box">
            <h4 class="page-title">Home Page Category</h4>
            <ol class="breadcrumb p-0">
                <li><a href="<?= base_url('') ?>">Dashboard</a></li>
                <li><a href="<?= base_url('HomePageCategory') ?>">HomePageCategory</a></li>
                <li class="active"> HomePageCategory </li>
            </ol>
            <div class="clearfix"></div>
        </div>
    </div>
</div>
<!-- end row -->
<?php $this->view('includes/notification.php'); ?>


<div class="row">
<div class="col-xs-12">
<div class="card-box">

<div class="row">
<div class="col-sm-12 col-xs-12">
<h4 class="header-title m-t-0">General Information</h4>
<p class="text-muted font-13 m-b-30">
    <?= validation_errors() ?>

</p>
    <div class="row">
        <div class="col-lg-8">
            <div class="form-group">
                <div class="row">
                    <form id="" action="" method="post">



                        <div class="col-xs-12 col-sm-12">
                            <div class="form-group clearfix">

                                <select name="NewArrivals" class="select2" id="" >

                                    <?php  foreach ($Categories as $Category): ?>
                                        <option  value="<?= $Category->CategoryId ?>"  > <?= $Category->CategoryTitle ?> </option>
                                    <?php endforeach; ?>
                                </select>

                            </div>
                        </div>
                        <div class="col-xs-12 col-sm-12">
                            <div class="form-group clearfix">
                                <button class="btn btn-success pull-right" > Save </button>
                                </div>
                            </div>

                    </form>


                </div>
            </div>
        </div>
        <div class="col-lg-4" >
            <div class="card-box">
                <h4 class="header-title m-t-0 m-b-30">Home Page Category Re-arrange</h4>

                <p id="status"></p>

                <input type="hidden" id="view" value="home_page_category"/>
                <input type="hidden" id="id" value="HomeCategoryId"/>
                <input type="hidden" id="action" value="<?= base_url('reorder/do_update') ?>"/>


                    <div class="record-list">
                        <ol id="sortable" class="ui-sortable">
                            <?php

                            if (is_array($records)):
                                foreach ($records as $k => $row):
                                    ?>

                                    <li class="ui-sortable-handle" style="background-color:#cccccc"
                                        id="conid_<?= $row->HomeCategoryId ?>">

                                        <a class="" role="alert" style="cursor: move">

                                            <?= $row->CategoryTitle ?>
                                            <i href="<?= current_url() . "/delete/$row->HomeCategoryId" ?>" class="delete-btn fa fa-times pull-right "></i>
                                        </a>

                                    </li>

                                <?php
                                endforeach;
                            endif;
                            ?>
                            </ol>
                    </div>

            </div>
        </div>
    </div>


</div>

</div>
<!-- end row -->


</div>
</div><!-- end col-->

</div>
<!-- end row -->


</div> <!-- container -->

</div> <!-- content -->

</div>
<!-- content -->

</div>
<!-- End content-page -->
<div id="product_pricing" style="display: none" >
    <div class="row" >
        <div class="col-lg-3" > <input type="text" class="form-control" placeholder="Code " name="price[$][code]" > </div>
        <div class="col-lg-3" > <input type="text" class="form-control" placeholder="Title " name="price[$][title]" > </div>
        <div class="col-lg-3" > <input type="text" class="form-control" placeholder="Amount" name="price[$][price]" > </div>
        <div class="col-lg-3" > <a onclick="_table_data_sheet.row_remove(this)" > <i class="fa fa-times" > Remove </i>  </a>  </div>
    </div>
</div>
<!-- ============================================================== -->
<!-- End Right content here -->
<!-- ============================================================== -->

<?php $this->view('includes/footer_start.php') ?>
<script src="<?= base_url() ?>assets/plugins/bootstrap-maxlength/bootstrap-maxlength.min.js" type="text/javascript"></script>
<!-- extra js start -->
<!-- multiupload -->
<script src="<?= base_url() ?>assets/plugins/jquery-ui/jquery.ui.widget.min.js"></script>
<script src="<?= base_url() ?>assets/plugins/jQuery-File-Upload/js/jquery.fileupload.js"></script>
<script src="<?= base_url() ?>assets/plugins/jQuery-File-Upload/js/jquery.iframe-transport.js"></script>
<script src="<?= base_url() ?>assets/plugins/jQuery-File-Upload/js/extras/load-image.min.js"></script>
<script src="<?= base_url() ?>assets/plugins/jQuery-File-Upload/js/jquery.fileupload-process.js"></script>
<script src="<?= base_url() ?>assets/plugins/jQuery-File-Upload/js/jquery.fileupload-image.js"></script>


<!-- magnific popup -->
<script src="<?= base_url() ?>assets/plugins/jquery.steps/build/jquery.steps.min.js" type="text/javascript"></script>

<script type="text/javascript" src="<?= base_url() ?>assets/plugins/jquery-validation/dist/jquery.validate.min.js"></script>
<!--wizard initialization-->
<script src="<?= base_url() ?>assets/pages/jquery.wizard-init.js" type="text/javascript"></script>

<script src="<?= base_url() ?>assets/ckeditor/ckeditor.js"></script>


<script type="text/javascript" src="<?= base_url() ?>assets/plugins/multiselect/js/jquery.multi-select.js"></script>
<script type="text/javascript" src="<?= base_url() ?>assets/plugins/jquery-quicksearch/jquery.quicksearch.js"></script>
<script src="<?= base_url() ?>assets/plugins/select2/js/select2.full.min.js" type="text/javascript"></script>




    <script>
    var resizefunc = [];
</script>






<script>

    $(function () {

        image_upload.init();
        image_upload.default_image();
        image_upload.default_doc();
        $("#img_load").hide();
        $("#img_file").hide();

    });

    image_upload = {
        init: function () {
            if ($("#image_upload").length) {
                var e = $("<button/>").addClass("btn btn-success btn-block").prop("disabled", !0).text("Processing...").on("click", function (e) {
                    var a = $(this), i = a.data();
                    a.off("click").text("Abort").on("click", function () {
                        a.remove(), i.abort()
                    }), i.submit().always(function () {
                        a.remove()
                    }), e.preventDefault()
                });
                $("#image_upload").fileupload({
                    url: URL.base + CONTROLLER + "/do_upload/",
                    dataType: "json",
                    autoUpload: !1,
                    acceptFileTypes: /(\.|\/)(gif|jpe?g|png)$/i,
                    maxFileSize: 5e6,
                    disableImageResize: /Android(?!.*Chrome)|Opera/.test(window.navigator.userAgent),
                    previewMaxWidth: 220,
                    previewMaxHeight: 220,
                    previewCrop: !0
                }).on("fileuploadsubmit", function (e, a) {
                        var i = $("#image_upload");
                        return a.formData = {files: i.data(a)}, a.formData.files ? void 0 : (i.focus(), !1)
                    }).on("fileuploadadd", function (a, i) {
                        i.context = $("<li/>").appendTo("#img_grid_upload"), $("#upload_progress").length || $("body").append('<div id="upload_progress"><i class="fa fa-spinner fa-spin"></i></div>'), $.each(i.files, function (a, o) {
                            var t = $('<div class="upload_img_actions">').wrapInner('<span class=" fa fa-times pull-right btn  btn-danger  " onclick="image_upload.remove($(this))" > </span>  '), n = $('<div class="upload_img_single thumbnail" />').append(t);
                            a || t.append(e.clone(!0).data(i)), n.appendTo(i.context)
                        })
                    }).on("fileuploadprocessalways", function (e, a) {
                        var i = a.index, o = a.files[i], t = $(a.context.children()[i]);
                        o.preview && t.prepend(o.preview), o.error && t.find(".upload_img_actions").append($('<div class="alert alert-danger"/>').text(o.error)), i + 1 === a.files.length && a.context.find("button").text("Upload").prop("disabled", !!a.files.error)
                    }).on("fileuploadprogressall", function (e, a) {
                        $("#upload_progress").addClass("show_progress");
                        var i = parseInt(a.loaded / a.total * 100, 10);
                        $("#upload_progress div").width(i + "%").html(i + "%");
                        100 == i && setTimeout("$('#upload_progress').removeClass('show_progress')", 500)
                    }).on("fileuploaddone", function (e, a) {
                        $.each(a.result.files, function (e, i) {
                            i.url ? $(a.context.children()[e]).find(".upload_img_actions").append('<div class="alert alert-success">  Upload success <input type="hidden" name="image[]" value="' + i.name + '" > </div>') : i.error && $(a.context.children()[e]).find(".upload_img_actions").append($('<div class="alert alert-danger"/>').text(i.error))
                        })
                    }).on("fileuploadfail", function (e, a) {
                        $("#upload_progress").addClass("show_progress"), $.each(a.files, function (e, i) {
                            $(a.context.children()[e]).find(".upload_img_actions").append($('<div class="alert alert-danger"/>').text("File upload failed."))
                        }), setTimeout("$('#upload_progress').removeClass('show_progress')", 500)
                    }).prop("disabled", !$.support.fileInput).parent().addClass($.support.fileInput ? void 0 : "disabled")
            }
        }, remove: function (e) {
            confirm("Do you want to remove this file ") && e.closest("li").remove()
        },
        default_image: function () {
            var e = $("<button/>").addClass("btn btn-success btn-block").prop("disabled", !0).text("Processing...").on("click", function (e) {
                var a = $(this), i = a.data();
                a.off("click").text("Abort").on("click", function () {
                    a.remove(), i.abort()
                }), i.submit().always(function () {
                    a.remove()
                }), e.preventDefault()
            }), a = null;
            $(".image_upload").click(function () {
                a = $(this)
            }).fileupload({
                    url: URL.base + CONTROLLER + "/do_upload/",
                    dataType: "json",
                    autoUpload: !1,
                    acceptFileTypes: /(\.|\/)(gif|jpe?g|png)$/i,
                    maxFileSize: 5e6,
                    disableImageResize: /Android(?!.*Chrome)|Opera/.test(window.navigator.userAgent),
                    previewMaxWidth: 220,
                    previewMaxHeight: 220,
                    previewCrop: !0
                }).on("fileuploadsubmit", function (e, a) {
                    var i = $(".image_upload");
                    return a.formData = {files: i.data(a)}, a.formData.files ? void 0 : (i.focus(), !1)
                }).on("fileuploadadd", function (i, o) {
                    $(a.data("for")).html(" "), o.context = $("<li/>").appendTo(a.data("for")), $("#upload_progress").length || $("body").append('<div id="upload_progress"><i class="fa fa-spinner fa-spin"></i></div>'), $.each(o.files, function (a, i) {
                        var t = $('<div class="upload_img_actions">').wrapInner('<span class=" fa fa-times pull-right btn  btn-danger" onclick="image_upload.remove($(this))" > </span> '), n = $('<div class="upload_img_single thumbnail" />').append(t);
                        a || t.append(e.clone(!0).data(o)), n.appendTo(o.context)
                    })
                }).on("fileuploadprocessalways", function (e, a) {
                    var i = a.index, o = a.files[i], t = $(a.context.children()[i]);
                    o.preview && t.prepend(o.preview), o.error && t.find(".upload_img_actions").append($('<div class="alert alert-danger"/>').text(o.error)), i + 1 === a.files.length && a.context.find("button").text("Upload").prop("disabled", !!a.files.error)
                }).on("fileuploadprogressall", function (e, a) {
                    $("#upload_progress").addClass("show_progress");
                    var i = parseInt(a.loaded / a.total * 100, 10);
                    $("#upload_progress div").width(i + "%").html(i + "%");
                    100 == i && setTimeout("$('#upload_progress').removeClass('show_progress')", 500)
                }).on("fileuploaddone", function (e, i) {
                    $.each(i.result.files, function (e, o) {
                        o.url ? $(i.context.children()[e]).find(".upload_img_actions").append('<div class="alert alert-success">Upload success <br/><input type="hidden" name="form[' + a.data("name") + ']" value="' + o.name + '" > </div>') : o.error && $(i.context.children()[e]).find(".upload_img_actions").append($('<div class="alert alert-danger"/>').text(o.error))
                    })
                }).on("fileuploadfail", function (e, a) {
                    $("#upload_progress").addClass("show_progress"), $.each(a.files, function (e, i) {
                        $(a.context.children()[e]).find(".upload_img_actions").append($('<div class="alert alert-danger"/>').text("File upload failed."))
                    }), setTimeout("$('#upload_progress').removeClass('show_progress')", 500)
                }).prop("disabled", !$.support.fileInput).parent().addClass($.support.fileInput ? void 0 : "disabled")
        },
        default_doc: function () {
            $('#doc_upload').fileupload({
                url: URL.base + CONTROLLER + "/do_doc_upload/",
                dataType: "json",
                autoUpload: 1,
                acceptFileTypes: /(\.|\/)(pdf)$/i,
                maxFileSize: 5e6,
                disableImageResize: /Android(?!.*Chrome)|Opera/.test(window.navigator.userAgent),
                previewCrop: !0
            }).on("fileuploadsubmit", function (e, a) {
//                console.log('fileuploadsubmit');
                    $("#img_load").show();
                }).on("fileuploadadd", function (i, o) {
//                console.log('fileuploadadd');
                    $("#img_load").show();
                }).on("fileuploadprocessalways", function (e, a) {
//                console.log('fileuploadprocessalways');
                    $("#img_load").show();
                }).on("fileuploadprogressall", function (e, a) {
//                console.log('fileuploadprogressall');
                    $("#img_load").hide();
                }).on("fileuploaddone", function (e, i) {
                    $("#document_file").val(i.result);
//                    console.log(i.result);
                    $(".inner").html("<a href='<?= base_url('media/doc/') ?>" + i.result + "' target='_black'><img id='img_file' src='https://cdn3.iconfinder.com/data/icons/line-icons-set/128/1-02-48.png' /></a><span class=' fa fa-times pull-right btn  btn-danger' onclick='image_upload.removedoc($(this))'> </span>");


                }).on("fileuploadfail", function (e, a) {
                    $("#document_file").val(i.result);
                    console.log(i.result);
                    $("#img_file").hide();
                    $('.inner').html("<b style='color: red'>Invalid File Type or File Upload Fail</b>");
                });
        }, removedoc: function (e) {
            confirm("Do you want to remove this file ") && $('.inner').html('') , $("#document_file").val(""), $("#img_file").hide();
        }
    }



</script>
<script>
    //    $('#sortable').onclick(function() {
    $(function () {

        $("#sortable").sortable({

            opacity: 0.6, cursor: 'move', update: function () {
                var self = $(this);
//                bootbox.confirm("Are you sure to re-arrange the record order ?", function (result) {
                var result = confirm("Are you sure to re-arrange the record order ?");
                if (result == true) {
                    var table = $("#view").val();
                    var id = $("#id").val();
                    var path = $("#action").val();
//                        console.log(table);
//                        console.log(path);
                    var order = self.sortable("serialize") + '&table=' + table + '&id=' + id;
//                        console.log(order);
                    $.post(path, order, function (theResponse) {
                        $('#legend').removeClass('preloader');
                        $("#status").html("<div class='animated fadeIn text-center alert alert-success'>Re-arrange Success </div>");
                        location.reload()
                    });
                }
//                });
            }
        });

    });
</script>
<!-- extra js end -->
<?php $this->view('includes/footer_end.php') ?>
