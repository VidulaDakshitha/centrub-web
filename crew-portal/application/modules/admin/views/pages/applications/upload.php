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

                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label for="name">Document Category </label>

                                                <select class="form-control" name="form[CategoryId]">.
                                                    <option value="" > Select Category</option>
                                                    <?php foreach ($categories_certificate as  $row):  ?>
                                                    <option value=" <?= $row->CategoryId ?>" > <?= $row->CategoryTitle ?></option>
                                                    <?php endforeach; ?>
                                                 </select>
                                                <?= form_error('form[CategoryId]') ?>
                                            </div>
                                        </div>



                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label> Document
                                                    <small> Doc: size less than 2MB[.PDF & .JPG only]</small>
                                                </label>
                                            </div>
                                            <div class="fileinput-button btn btn-success sepH_b">
                                                <i class="fa fa-plus"></i>
                                                <span> Add file </span>

                                                <input class="doc_upload" id="doc_upload"
                                                       data-name="Document" type="file" name="userfiledoc">
                                            </div>

                                            <img id="img_file"
                                                 src="https://cdn3.iconfinder.com/data/icons/line-icons-set/128/1-02-48.png"
                                                 alt="document, download, file, files, pdf icon" width="48" height="48">
                                          <!--  <img id="img_load" src="<?/*= base_url('media/images/30-1.gif') */?>"
                                                 alt="document, download, file, files, pdf icon" width="48" height="48">-->
                                            <input type="hidden" name="form[Document]" id="document_file"
                                                   value="<?= $obj->Document ?>">



                                            <span class="inner">
                                                <li style="list-style: none">
                                                    <?php if ($obj->Document): ?>
                                                    <a href="<?= base_url('media/doc/') . $obj->Document ?>"
                                                       target="_blank">


                                                        <img id="img_file1"
                                                             src="https://cdn4.iconfinder.com/data/icons/ballicons-2-new-generation-of-flat-icons/100/archive-512.png"
                                                             alt="document, download, file, files, pdf icon" width="48"
                                                             height="48">

                                                    </a>

                                                    <div class="upload_doc_actions">
                                                                <span class=" fa fa-times pull-right btn  btn-danger  "
                                                                      onclick="image_upload.removedoc($(this))"> </span>
                                                    </div>
                                                </li>

                                                <?php endif; ?>

                                            </span>


                                            <?= form_error('form[Document]') ?>
                                        </div>








                                    </div>
                                </div>


                            </div>
                        </div>
                    </div>






                    <button class="btn btn-success pull-right"> Save</button>

                    <?= form_close() ?>

<br/>
<br/>

                    <div>
                        <div class="card-box">
                            <h4 class="header-title m-t-0 m-b-30">Current Documrnt</h4>

                            <div class="row ">
                                <div class="col-lg-12 col-sm-12 col-xs-12 col-md-12 col-xl-12">
                                    <table id="datatable" class=" table table-striped ">
                                        <thead>
                                        <tr>
                                            <th> #</th>
                                            <th> Document Title</th>
                                            <th> Document Type</th>
                                            <th> Action</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <?php foreach ($obj as $k => $row): $doc=explode(".",$row->Document)?>
                                            <tr>
                                                <td> <?= $k+1 ?> </td>
                                                <td> <?= $row->CategoryTitle ?></td>
                                                <td> <?= $doc['1']=='jpg'?'Image':'PDF'  ?> </td>
                                                <td class="text-center">

                                                    <a href="<?= base_url() . "applications/document_delete/".$row->ApplicationsId.'/'.$row->CategoryId  ?>"
                                                       class="btn btn-danger fa fa-times delete-btn "> Delete </a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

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
                        var t = $('<div class="upload_img_actions">').wrapInner('<input class="form-control image_name" type="hidden" name="form_data[2][image_name]" id="image_name_2" value=""><span class=" fa fa-times pull-right btn  btn-danger  " onclick="image_upload.remove($(this))" > </span>  '), n = $('<div class="upload_img_single thumbnail" />').append(t);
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

                //*****************THARANIYA 2018-09-12********************//
                a = $(this)
                cat_id=a[0]['defaultValue'];
                //************************//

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

                //*****************THARANIYA 2018-09-12********************//
                var name=o.files[0]['name'];
                var cato_id= o.fileInput[0]['defaultValue'];
                        //*****************************//

                $(a.data("for")).html(" "), o.context = $("<li/>").appendTo(a.data("for")), $("#upload_progress").length || $("body").append('<div id="upload_progress"><i class="fa fa-spinner fa-spin"></i></div>'), $.each(o.files, function (a, i) {
                    var t = $('<div class="upload_img_actions">').wrapInner('<input class="form-control image_name" type="hidden" name="form_data['+cato_id +'][image_name]" id="image_name_'+cato_id +'" value='+name+'> <span class=" fa fa-times pull-right btn  btn-danger  " onclick="image_upload.remove($(this))" > </span> '), n = $('<div class="upload_img_single thumbnail" />').append(t);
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

                    //*****************THARANIYA 2018-09-12********************//
                    var name=o.name;
                    var image_name='image_name_'+cat_id;
                    $('#'+image_name).val(name);
                    //******************************//

                    o.url ? $(i.context.children()[e]).find(".upload_img_actions").append('<div class="alert alert-success">Upload success <br/><input type="hidden" name="form['+i.fileInput[0].attributes[4].nodeValue+'][' + a.data("name") + ']" value="' + o.name + '" > </div>') : o.error && $(i.context.children()[e]).find(".upload_img_actions").append($('<div class="alert alert-danger"/>').text(o.error))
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
                $(".inner").html("<a href='<?= base_url('media/doc/') ?>" + i.result + "' target='_black'><img id='img_file' src='https://cdn4.iconfinder.com/data/icons/ballicons-2-new-generation-of-flat-icons/100/archive-512.png' width='48' /></a><span class=' fa fa-times pull-right btn  btn-danger' onclick='image_upload.removedoc($(this))'> </span>");


            }).on("fileuploadfail", function (e, a) {
                $("#document_file").val(i.result);
                console.log(i.result);
                $("#img_file").hide();
                $('.inner').html("<b style='color: red'>Invalid File Type or File Upload Fail</b>");
            });
        }, removedoc: function (e) {
            confirm("Do you want to remove this file ") && $('.inner').html('') , $("#document_file").val(""), $("#img_file").hide();
        }
    };



</script>

<!-- extra js end -->
<?php $this->view('includes/footer_end.php') ?>
