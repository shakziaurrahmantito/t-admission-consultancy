<!DOCTYPE html>
<html>
<head>
   <meta charset="utf-8">
   <meta name="viewport" content="width=device-width, initial-scale=1">
   <title>@yield('title')</title>
  <link rel="stylesheet" href="{{asset('backend/css/uikit.min.css')}}">
  <link rel="stylesheet" href="{{asset('backend/css/font-awesome.min.css')}}">
  <link rel="shortcut icon" href="{{isset($setting->logo) ? asset($setting->logo) : ''}}" type="image/x-icon">
  <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.5.2/css/bootstrap.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.css">
  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">
  <link rel="stylesheet" href="{{asset('backend/css/style.css')}}">
  <script src="{{asset('backend/ckeditor/ckeditor.js')}}"></script>
  <link rel="stylesheet" href="{{asset('backend/css/custom.style.css')}}">
    <style type="text/css">
      .side-menu{}
      .side-menu li{font-size: 18px;
          border-bottom: 1px solid #9db3c9;
          margin-top: 10px;
        }
      .side-menu li:last-child{
        border-bottom: none;
      }
      .side-menu li a{color: #eedddd;}
      .side-menu li i{margin-right: 10px;}
      .side-menu li ul li{
        font-size: 18px;
        border-bottom: none;
        margin-top: 10px;
      }
      .side-menu li a:hover{
        color: #b39292;
      }
      .side-menu li a:hover{
        text-decoration: none;
      }
      .navbar-nav li a{
        font-size: 18px;
      }
      .navbar-nav li a i{
        font-size: 18px;
        margin-right: 5px;
      }
    </style>
  </head>
	<body>
		@include("backend.inc.header")
		@include("backend.inc.sidebar")
		@yield('content')
<!--Setting update modal -->
	<div class="modal fade" id="settingupdate" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
	  <div class="modal-dialog modal-lg" role="document">
	    <div class="modal-content">
	      <div class="modal-header">
	        <h5 class="modal-title" id="exampleModalLabel">Website setup</h5>
	        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
	          <span aria-hidden="true">&times;</span>
	        </button>
	      </div>
	      <div class="modal-body">

	        <form id="settingFormUpdate" method="post" enctype="multipart/form-data">
	          @csrf
	          <div class="form-group">
	              <input type="text" name="name" id="name" class="form-control" value="" placeholder="Enter title *">
	              <small class="form-text" id="errsname"></small>
	          </div>

	          <div class="form-group">
	              <input type="text" name="address" id="address" class="form-control" value="" placeholder="Enter address *">
	              <small class="form-text" id="errsaddress"></small>
	          </div>

	          <div class="form-group">
	              <input type="file" name="logo" id="logo" class="form-control-file">
	              <small class="form-text" id="errslogo">* Logo must be less than 1 MB..</small>
	          </div>

	          <div class="form-group">
	              <input type="text" name="email" id="email" class="form-control" value="" placeholder="Email address *">
	              <small class="form-text" id="errsemail"></small>
	          </div>


	          <div class="form-group">
	              <input type="tel" name="phone" id="phone" value="" class="form-control" placeholder="Phone number *">
	              <small class="form-text" id="errsphone"></small>
	          </div>

	          <div class="form-group">
	              <input type="text" name="maps" id="maps" value="" class="form-control" placeholder="Maps Embed Code">
	              <small class="form-text" id="errsmaps"></small>
	          </div>

	          <div class="form-group">
	              <input type="file" name="banner" id="banner" class="form-control-file">
	              <small class="form-text" id="errsbanner">*Banner image size 1200x500 and less than 1 MB.</small>
	          </div>

	          <div class="form-group">
	              <textarea class="form-control" rows="2" placeholder="Sort information" name="information">{{isset($settingData->information) ? $settingData->information : ''}}</textarea>
	              <small class="form-text" id="errinformation"></small>
	          </div>

	          <div class="form-group">
	              <input type="text" name="keywords" id="keywords" class="form-control" value="{{isset($settingData->keywords) ? $settingData->keywords : ''}}" placeholder="Meta keywords">
	              <small class="form-text" id="errskeywords"></small>
	          </div>

	          <div class="form-group">
	              <textarea class="form-control" rows="5" placeholder="Meta Description" name="metadescription">{{isset($settingData->metadescription) ? $settingData->metadescription : ''}}</textarea>
	              <small class="form-text" id="errsdescription"></small>
	          </div>
	          <button type="submit" class="btn btn-primary">Save Update</button>
	        </form>

	      </div>
	    </div>
	  </div>
	</div>
   <section id="copyright-section" class="py-3 text-center text-light">
        <div class="container">
          <div class="row">
            <div class="col">
              <p class="lead mb-0">Copyright &copy; <?php echo date('Y'); ?>, bluebelltex All rights reserved.</p>
            </div>
          </div>
        </div>
   </section>
  <!--JavaScript-->
  <script src="{{asset('backend/js/jquery.min.js')}}"></script>
  <script src="{{asset('backend/js/popper.min.js')}}"></script>
  <script src="{{asset('backend/js/bootstrap.min.js')}}"></script>
  <script src="{{asset('backend/js/uikit.min.js')}}"></script>
  <script src="{{asset('backend/js/uikit-icons.min.js')}}"></script>
  <script type="text/javascript" src="{{asset('backend/js/printThis.js')}}"></script>
  <script type="text/javascript" src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
  <script type="text/javascript" src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>
  <script src="{{asset('backend/js/main.js')}}"></script>
  <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script type="text/javascript">
        toastr.options = {
          "closeButton": true,
          "debug": false,
          "newestOnTop": false,
          "progressBar": false,
          "positionClass": "toast-bottom-right",
          "preventDuplicates": false,
          "onclick": null,
          "showDuration": "300",
          "hideDuration": "1000",
          "timeOut": "5000",
          "extendedTimeOut": "1000",
          "showEasing": "swing",
          "hideEasing": "linear",
          "showMethod": "fadeIn",
          "hideMethod": "fadeOut"
        }
        @if(Session::has('success'))
            toastr.success('{{Session::get('success')}}');
            @php
                Session::forget("success");
            @endphp
        @elseif(Session::has('info'))
            toastr.info('{{Session::get('info')}}')
            @php
                Session::forget("info");
            @endphp
        @elseif(Session::has('warning'))
            toastr.warning('{{Session::get('warning')}}')
            @php
                Session::forget("warning");
            @endphp
        @elseif(Session::has('error'))
            toastr.error('{{Session::get('error')}}')
            @php
                Session::forget("error");
            @endphp
        @endif

	    $("#settingModal").click(function(){
	        $("#settingFormUpdate")[0].reset();
	        $("#settingupdate").modal({
	            backdrop : 'static'
	        });
	    });


    // $.fn.modal.Constructor.prototype._enforceFocus = function() {
    // var $modalElement = this.$element;
    // $(document).on('focusin.modal',function(e) {
    //         if ($modalElement.length > 0 && $modalElement[0] !== e.target
    //             && !$modalElement.has(e.target).length
    //             && $(e.target).parentsUntil('*[role="dialog"]').length === 0) {
    //             $modalElement.focus();
    //         }
    //     });
    // };



    $("#settingFormUpdate").submit(function(){
      for(instance in CKEDITOR.instances) {
          CKEDITOR.instances[instance].updateElement();
      }
      var form = $("#settingFormUpdate").get(0);
          $.ajax({
            url : "",
            method: "post",
            data : new FormData(form),
            contentType : false,
            processData : false,
            beforeSend : function(){
                $(document).find(".form-text").text("");
            },
            success: function(response){
                if(response.status == "validatorError"){
                    $.each(response.data, function(key, value){
                        $("#errs"+key).text(value).css("color","red");
                    });
                }
                if(response.reload == true){
                    location.reload();
                    $("#settingFormUpdate")[0].reset();
                }
            }
          });
        return false;
    });

    </script>
    @yield("script")
  <script type="text/javascript">
    new DataTable('#example');
    $(".paddingHeight").css("min-height", $(window).height()-120);
  </script>
  </body>
</html>