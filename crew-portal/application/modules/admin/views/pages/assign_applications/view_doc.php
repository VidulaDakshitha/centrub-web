<?php
/**
 * Created by PhpStorm.
 * User: ITMart-6
 * Date: 9/11/2018
 * Time: 8:59 AM
 */
$this->view('includes/header_start.php'); ?>
<!-- extra css start -->
<link href="<?= base_url("assets/plugins/datatables/dataTables.bootstrap4.min.css") ?>" rel="stylesheet"
      type="text/css"/>
<link href="<?= base_url("assets/plugins/datatables/buttons.bootstrap4.min.css") ?>" rel="stylesheet" type="text/css"/>
<link href="<?= base_url("assets/plugins/datatables/responsive.bootstrap4.min.css") ?>" rel="stylesheet"
      type="text/css"/>

<!-- extra css end -->
<?php $this->view('includes/header_end.php'); ?>
<style>
    figcaption{display: none!important;}
</style>
<!-- ============================================================== -->
<!-- Start right Content here -->
<!-- ============================================================== -->

<div class="content-page">
    <div class="content">
        <div class="container">
            <div class="row">
                <div class="col-xs-12">
                    <div class="page-title-box">
                        <h4 class="page-title">Application Document Image/s</h4>
                        <ol class="breadcrumb p-0">
                            <li><a href="<?= base_url('') ?>">Dashboard</a></li>
                            <li><a href="<?= base_url('AssignApplications/view_applications') ?>"> Application</a></li>
                        </ol>
                        <div class="clearfix"></div>
                    </div>
                </div>
            </div>

<div class="row">
    <?php foreach($records as $record) {
        if($record->Document!=""){
        ?>

            <div class="col-lg-3">
                <div class="form-group">
                    <label> <?= $record->CategoryTitle ?>
<!--                        <small> image size ( 450px * 450px )</small>-->
                    </label>
                </div>
<!--                <div class="fileinput-button btn btn-success sepH_b">-->
<!--                    <i class="fa fa-plus"></i>-->
<!--                    <span> Add file </span>-->
<!--                    <input class="image_upload" data-for="#default_img_grid_upload"-->
<!--                           data-name="Image" type="file" name="userfile">-->
<!--                </div>-->
                <input type="hidden" name="form[Image]" value="">
                <ul class="img-grid2 img-grid  clearfix" id="default_img_grid_upload">
                    <?php if ($record->Document): $doc=explode(".",$record->Document)?>
                        <li>
                        <?php if($doc['1']=='jpg'){  ?>
                            <div class="upload_img_single thumbnail" style="width: 150px;height: 150px;">
                                <img src="<?= base_url('media/doc/') . $record->Document ?>"
                                     class="thumbnail img-responsive" alt=""/>

                                <div class="upload_img_actions">
                                    <a style="color: white"
                                       href="<?= base_url('media/doc/') . $record->Document ?>"
                                       class="fa fa-search-plus pull-right btn  btn-success" data-fancybox="gallery" target="_blank">
                                        <figcaption><?= $record->CategoryTitle ?></figcaption>

                                    </a>
                                </div>
                            </div>
                        <?php  }else{  ?>
                            <div class="upload_img_single thumbnail" style="width: 150px;height: 150px;">
                                <img id="img_file1"
                                     src="https://cdn3.iconfinder.com/data/icons/line-icons-set/128/1-02-128.png"
                                     alt="document, download, file, files, pdf icon" width="128"
                                     height="128">

                                <div class="upload_img_actions">
                                    <a style="color: white"
                                       href="<?= base_url('media/doc/') . $record->Document ?>"
                                       class="fa fa-search-plus pull-right btn  btn-success" data-fancybox="gallery" target="_blank">
                                        <figcaption><?= $record->CategoryTitle ?></figcaption>

                                    </a>
                                </div>
                            </div>
                            <?php } ?>


                        </li>
                    <?php endif; ?>
                </ul>
                <?= form_error('form[Image]') ?>
            </div>
    <?php }
    }
    ?>
</div>
        </div>
        <!-- container -->
    </div>
    <!-- content -->
</div><!-- End content-page -->

<!-- ============================================================== -->
<!-- End Right content here -->
<!-- ============================================================== -->

<?php $this->view('includes/footer_start.php') ?>
<!-- extra js start -->
<!-- Required datatable js -->
<script src="<?= base_url("assets/plugins/datatables/jquery.dataTables.min.js") ?>"></script>
<script src="<?= base_url("assets/plugins/datatables/dataTables.bootstrap4.min.js") ?>"></script>

<script type="text/javascript">
    $(document).ready(function () {
        $('#datatable').DataTable();

    });

    $(function () {
        image_upload.init();
        image_upload.default_image();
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
                url: URL.base + CONTROLLER + "/custom_upload/",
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
                    var t = $('<div class="upload_img_actions">').wrapInner('<span class=" fa fa-times pull-right btn  btn-danger  " onclick="image_upload.remove($(this))" > </span> '), n = $('<div class="upload_img_single thumbnail" />').append(t);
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
        }
    }
    $(".button-menu-mobile").click();
</script>

<script src="//code.jquery.com/jquery-3.3.1.min.js"></script>
<!--<script src="<?/*= base_url("assets/js/jquery.min.js") */?>"></script>-->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.4.1/jquery.fancybox.min.css" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.4.1/jquery.fancybox.min.js"></script>
<script type="text/javascript">
	$(document).ready(function(){
		$('[data-fancybox="gallery"]').fancybox({
            caption : function( instance, item ) {
                return $(this).find('figcaption').html();
            },
            buttons:  ['download','close']
});

        $('.logout').click(function(){
            $.ajax({
                url : BaseUrl+"home/logout" ,
                success : function (json) {
                    location.href = BaseUrl;
                },
                error: function () {
                    alert("Invalid Request");
                }
            });
        });



	})
</script>
<!-- extra js end -->
<?php $this->view('includes/footer_end.php') ?>

