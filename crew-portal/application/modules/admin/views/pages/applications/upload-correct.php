<?php $this->view('includes/header_start.php'); ?>
<!-- extra css start -->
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
                        <h4 class="page-title">Document Upload</h4>
                        <ol class="breadcrumb p-0">
                            <li><a href="<?= base_url('') ?>">Dashboard</a></li>
                            <li><a href="<?= base_url('applications') ?>"> Applications</a></li>
                            <li class="active"> Document Upload <?= empty($obj->BankId) ? "Create" : "Edit" ?> </li>
                        </ol>
                        <div class="clearfix"></div>
                    </div>
                </div>
            </div>
            <!-- end row -->

            <?php $this->view('includes/notification.php'); ?>

            <div class="row">
                <div class="col-sm-12">
                    <?= form_open() ?>

                    <div class="card-box">
                        <h4 class="header-title m-t-0 m-b-30">Applicant's Information</h4>

                        <div class="row">
                            <div class="col-lg-12">
                                <div class="form-group">
                                    <div class="row">




                                        <div class="col-lg-12">
                                            <div class="form-group">
                                                <label for="name">Name </label>
                                                <input type="text"
                                                       value="<?= $obj_data->Surname ?> <?= $obj_data->GivenName ?>"
                                                       class="form-control" disabled>
                                            </div>
                                        </div>

                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label for="name">Passport Number </label>
                                                <input type="text"
                                                       value="<?= $obj_data->PassportNO ?>"
                                                       class="form-control" disabled>
                                            </div>
                                        </div>

                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label for="name">CDC Number </label>
                                                <input type="text"
                                                       value="<?= $obj_data->NCDCNo ?>"
                                                       class="form-control" disabled>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-box">
                        <h4 class="header-title m-t-0 m-b-30">General Information</h4>

                        <div class="row">
                            <div class="col-lg-12">
                                <div class="form-group">
                                    <div class="row">




                                        <?php foreach ($categories_certificate as  $row):  ?>
                                            <?php if($obj){?>
                                                <?php foreach ($obj as $k => $obj_row): ?>
                                                    <?php if($row->CategoryId==$obj_row->CategoryId){  ?>
                                                        <div class="col-lg-6">
                                                            <div class="form-group">
                                                                <label> <?= $row->CategoryTitle ?>
                                                                    <small> image size ( 150px * 100px )</small>
                                                                </label>
                                                            </div>
                                                            <div class="fileinput-button btn btn-success sepH_b">
                                                                <i class="fa fa-plus"></i>
                                                                <span> Add file </span>
                                                                <input class="image_upload" data-for="#default_img_grid_upload_<?= $row->CategoryId?>"
                                                                       data-name="Image" type="file" name="userfile" data-id="<?= $row->CategoryId?>" value="<?= $row->CategoryId?>">
                                                            </div>
                                                            <input type="hidden" name="form_data[<?= $row->CategoryId?>][CategoryId]" value="<?= $row->CategoryId?>">
                                                            <!-- <input class="form-control image_name" type="text" name="form_data[<?= $row->CategoryId?>][image_name]" id="image_name_<?= $row->CategoryId?>" value="<?= $obj_row->Image?>"> -->
                                                            <input type="hidden" name="form_data[<?= $row->CategoryId?>][Image]" value="<?= $obj_row->Image?>" id="img_<?= $row->CategoryId?>">

                                                            <ul class="img-grid2 img-grid  clearfix" id="default_img_grid_upload_<?= $row->CategoryId?>">
                                                                <input type="text" value="test">
                                                                <?php if ($obj_row->Image): ?>
                                                                    <li>
                                                                        <div class="upload_img_single thumbnail">
                                                                            <input class="form-control image_name" type="text" name="form_data[<?= $row->CategoryId?>][image_name]" id="image_name_<?= $row->CategoryId?>" value="<?= $obj_row->Image?>">
                                                                            <img src="<?= UPT . $obj_row->Image ?>"
                                                                                 class="thumbnail img-responsive" alt=""/>
                                                                            <div class="upload_img_actions">
                                                                        <span class=" fa fa-times pull-right btn  btn-danger  "
                                                                              onclick="image_upload.remove($(this))" data-id="<?= $row->CategoryId?>"> </span>
                                                                                <a style="color: white" target="_blank"
                                                                                   href="<?= UP . $obj_row->Image ?>"
                                                                                   class="fa fa-search-plus pull-right btn  btn-success">
                                                                                </a>
                                                                            </div>
                                                                        </div>
                                                                    </li>
                                                                <?php endif; ?>
                                                            </ul>
                                                            <?= form_error('form[Image]') ?>
                                                        </div>
                                                    <?php } ?>
                                                <?php endforeach; ?>

                                            <?php }else{ ?>
                                                <div class="col-lg-6">
                                                    <div class="form-group">
                                                        <label> <?= $row->CategoryTitle ?>
                                                            <small> image size ( 150px * 100px )</small>
                                                        </label>
                                                    </div>
                                                    <div class="fileinput-button btn btn-success sepH_b">
                                                        <i class="fa fa-plus"></i>
                                                        <span> Add file </span>
                                                        <input class="image_upload" data-for="#default_img_grid_upload_<?= $row->CategoryId?>"
                                                               data-name="Image" type="file" name="userfile" data-id="<?= $row->CategoryId?>" value="<?= $row->CategoryId?>">

                                                    </div>
                                                    <input  type="hidden" name="form_data[<?= $row->CategoryId?>][CategoryId]" value="<?= $row->CategoryId?>">
                                                    <!-- <input class="form-control image_name" type="text" name="form_data[<?= $row->CategoryId?>][image_name]" id="image_name_<?= $row->CategoryId?>" value="">-->
                                                    <ul class="img-grid2 img-grid  clearfix" id="default_img_grid_upload_<?= $row->CategoryId?>">

                                                    </ul>
                                                    <?= form_error('form[Image]') ?>
                                                </div>
                                            <?php } ?>
                                        <?php endforeach; ?>








                                    </div>
                                </div>


                            </div>
                        </div>
                    </div>






                    <button class="btn btn-success pull-right"> Save</button>

                    <?= form_close() ?>
                </div>
                <!-- end row -->
            </div>
        </div>
        <!-- end col -->
    </div>
    <!-- end row -->

</div>
<!-- container -->

</div>
<!-- content -->

</div>
<!-- End content-page -->

<!-- ============================================================== -->
<!-- End Right content here -->
<!-- ============================================================== -->

<?php $this->view('includes/footer_start.php') ?>
<!-- extra js start -->
<!-- multiupload -->
<script src="<?= base_url() ?>assets/plugins/jquery-ui/jquery.ui.widget.min.js"></script>
<script src="<?= base_url() ?>assets/plugins/jQuery-File-Upload/js/jquery.fileupload.js"></script>
<script src="<?= base_url() ?>assets/plugins/jQuery-File-Upload/js/jquery.iframe-transport.js"></script>
<script src="<?= base_url() ?>assets/plugins/jQuery-File-Upload/js/extras/load-image.min.js"></script>
<script src="<?= base_url() ?>assets/plugins/jQuery-File-Upload/js/jquery.fileupload-process.js"></script>
<script src="<?= base_url() ?>assets/plugins/jQuery-File-Upload/js/jquery.fileupload-image.js"></script>
<!-- magnific popup -->

<script src="<?= base_url() ?>assets/ckeditor/ckeditor.js"></script>




<script>
    var cat_id="";
    function get_data_id(id){
//        console.log(id.fileInput[0].attributes[4].nodeValue);
        var data_id=id.fileInput[0].attributes[4].nodeValue;
//        return data_id;
    }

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
                        var t = $('<div class="upload_img_actions">').wrapInner('<input class="form-control image_name" type="text" name="form_data[2][image_name]" id="image_name_2" value=""><span class=" fa fa-times pull-right btn  btn-danger  " onclick="image_upload.remove($(this))" > </span>  '), n = $('<div class="upload_img_single thumbnail" />').append(t);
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
//                        alert(i.name);
                        console.log(i.name);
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
            e.closest("input").val('hujdei')
//            alert(e);
//            alert('kke');
            var a = $(this);
//   console.log(e);
            console.log(a);
//            console.log(e.closest("input"));
//            var remove_id=e.closest("input");
//            console.log(remove_id['baseURI']);
//            console.log(remove_id['context']);
////            console.log(e[0].attributes[2].nodeValue);
//            console.log(e.fileInput[0].attributes[2]['data-id']);
////            var doc_title='#img'+e[0].attributes[2].nodeValue;
//            $('#img3').val('');
//            console.log(doc_title);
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
            $(".image_upload").click(function (element) {
                alert('hi');
                a = $(this)
//                console.log(a);
//                console.log(a[0]['defaultValue']);
                cat_id=a[0]['defaultValue'];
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
//                var name=o.name;
//                console.log(o.files[0]);
//                console.log(o.files[0]['name']);
                var name=o.files[0]['name'];
                var cato_id= o.fileInput[0]['defaultValue']
//                console.log(o.fileInput[0]['defaultValue']);
                $(a.data("for")).html(" "), o.context = $("<li/>").appendTo(a.data("for")), $("#upload_progress").length || $("body").append('<div id="upload_progress"><i class="fa fa-spinner fa-spin"></i></div>'), $.each(o.files, function (a, i) {
                    var t = $('<div class="upload_img_actions">').wrapInner('<input class="form-control image_name" type="text" name="form_data['+cato_id +'][image_name]" id="image_name_'+cato_id +'" value='+name+'> <span class=" fa fa-times pull-right btn  btn-danger  " onclick="image_upload.remove($(this))" > </span> '), n = $('<div class="upload_img_single thumbnail" />').append(t);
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
//                    console.log(i.result);
//                    console.log(o.name);
                    var name=o.name;
                    var fff= $(i).closest('input').find('.image_name').val()

                    var xxx='image_name_'+cat_id;
                    $('#'+xxx).val(name);
                    //$('#image_name').val('huhuhu');

                    o.url ? $(i.context.children()[e]).find(".upload_img_actions").append('<div class="alert alert-success">Upload success <br/><input type="hidden" name="form['+i.fileInput[0].attributes[4].nodeValue+'][' + a.data("name") + ']" value="' + o.name + '" > </div>') : o.error && $(i.context.children()[e]).find(".upload_img_actions").append($('<div class="alert alert-danger"/>').text(o.error))
                })
            }).on("fileuploadfail", function (e, a) {
                $("#upload_progress").addClass("show_progress"), $.each(a.files, function (e, i) {
                    $(a.context.children()[e]).find(".upload_img_actions").append($('<div class="alert alert-danger"/>').text("File upload failed."))
                }), setTimeout("$('#upload_progress').removeClass('show_progress')", 500)
            }).prop("disabled", !$.support.fileInput).parent().addClass($.support.fileInput ? void 0 : "disabled")
        }
    };



</script>

<!-- extra js end -->
<?php $this->view('includes/footer_end.php') ?>
