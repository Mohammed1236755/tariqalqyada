<div>
    <div class="kt-subheader   kt-grid__item" id="kt_subheader">
        <div class="kt-subheader__main">
            <h3 class="kt-subheader__title">{{__('Dashboard ')}}</h3>
            <span class="kt-subheader__separator kt-hidden"></span>
            <div class="kt-subheader__breadcrumbs">
                <a wire__navigate href="{{ route('dashboard') }}" class="kt-subheader__breadcrumbs-home">
                    <i class="icon-home"></i>
                    {{__('Home ')}}
                </a>
                <span class="kt-subheader__breadcrumbs-separator"></span>
                <a wire__navigate href="{{ $indexRoute }}" class="kt-subheader__breadcrumbs-link ">
                    {{ $pageTitle }}
                </a>
                <span class="kt-subheader__breadcrumbs-separator"></span>
                <a href="#" class="kt-subheader__breadcrumbs-link kt-subheader__breadcrumbs-link--active">
                    {{ __('Scan the QR code') }}
                </a>
            </div>
        </div>
    </div>
    <!-- end:: Content Head -->
    <!-- begin:: Content -->
    <div class="kt-content  kt-grid__item kt-grid__item--fluid" id="kt_content">
        <!--Begin::Dashboard 1-->
        <!--Begin::Section-->
        <!--begin::Portlet-->
        <div class="kt-portlet">
            <div class="kt-portlet__head">
                <div class="kt-portlet__head-label">
                    <h3 class="kt-portlet__head-title">
                        <span wire:ignore>
                            {{ __('Scan the QR code') }}
                        </span>
                    </h3>
                </div>
            </div>
            <div class="kt-portlet__body">
                <div wire:ignore class="row mb-4 justify-content-center">
                    <div style="width: 500px" id="reader"></div>
                </div>
            </div>
        </div>
        <!--End::Section-->
    </div>
    <!-- end:: Content -->

    <div class="modal modalFade default_modal_wrapper" id="change_arrived_status" data-backdrop="static" tabindex="-1"
        role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true" wire:ignore.self>
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-body">
                    <div class="swal2-icon swal2-info swal2-animate-info-icon" style="display: flex;"></div>
                    <div class="msg">
                        <h3>هذا الحجز موجود بالفعل</h3>

                        <p>هل تريد نقلك لصفحة الحجز الحجز؟</p>

                        <button type="button" class="swal2-styled swal2-confirm " data-dismiss="modal"
                            data-bs-dismiss="modal" wire:click='changeArrivedStatus'>{{__('Yes')}}</button>
                        <button type="button" class="swal2-styled swal2-cancel " data-dismiss="modal"
                            data-bs-dismiss="modal">{{__('No')}}</button>
                    </div>
                </div>
            </div>
        </div>
    </div>


</div>

@push('js')
<script src="https://cdnjs.cloudflare.com/ajax/libs/html5-qrcode/2.3.8/html5-qrcode.min.js"></script>


<script>
    Livewire.on('big-fail', (event) => {

         toastr.info(event.message)
        setTimeout(() => {

            html5QrCode.resume();
        }, 1000);

       });

    // Start the scanner
    function onScanSuccess(decodedText, decodedResult) {

        // @if (!$scan_lodeing)

        // Handle the result here
        console.log(`Code matched = ${decodedText}`, decodedResult);
        @this.setArrivedUUID(decodedText);

        html5QrCode.pause(true);
        // $('#change_arrived_status').modal('show');
        // @endif

        // document.getElementById('qr-result').innerText = `QR Code: ${decodedText}`;
    }

    function onScanError(errorMessage) {
        // Handle scan error
        // toastr.error(errorMessage)

        // console.warn(`Error scanning QR code: ${errorMessage}`);
    }

    const html5QrCode = new Html5Qrcode("reader");


    // function onScanSuccess(decodedText, decodedResult) {
    //     // Handle on success condition with the decoded text or result.
    //     console.log(`Scan result: ${decodedText}`, decodedResult);
    // }

    // var html5QrcodeScanner = new Html5QrcodeScanner(
        // "reader", { fps: 10, qrbox: 350 });
    // html5QrcodeScanner.render(onScanSuccess,onScanError);

    // Start scanning the QR code from the camera
    html5QrCode.start(
        { facingMode: "environment" }, // Rear camera
        {
            fps: 10,    // Scans per second
            qrbox: { width: 300, height: 300 }  // Define scanner box size
        },
        onScanSuccess,
        onScanError
    ).catch(err => {
        console.error(`Unable to start scanning, error: ${err}`);
    });
</script>
@endpush