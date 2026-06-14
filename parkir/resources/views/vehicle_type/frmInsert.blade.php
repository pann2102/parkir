<div class="row">
    <div class="col-12">
        <div class="card mb-4">
            <div class="card-header pb-0">
                <h6>Input {{ $title }} Data</h6>
            </div>
            <div class="card-body px-0 pt-0 pb-2">

                <form action="{{ route('vehicle_type.store') }}" method="POST" enctype="multipart/form-data" id="frm">

                    @csrf

                    <div class="table-responsive p-0">
                        <div class="mb-3">
                            <label for="Judul" class="form-label">VEHICLE TYPE</label>
                            <input type="text" class="form-control" id="jenis" name="jenis"
                                placeholder="Input Vehicle Type Name">
                        </div>

                        <div class="mb-3">
                            <label for="Judul" class="form-label">FIRST HOUR CHARGES</label>
                            <input type="text" class="form-control" id="perjam_pertama" name="perjam_pertama"
                                placeholder="Input First Hour Charges Motorcycle">
                        </div>

                        <div class="mb-3">
                            <label for="Judul" class="form-label">NEXT HOURLY CHARGES</label>
                            <input type="text" class="form-control" id="perjam_berikutnya" name="perjam_berikutnya"
                                placeholder="Input Next Hourly Charges Car">
                        </div>
  
                        <div class="mb-3">
                            <label for="Judul" class="form-label">MAX COST PER DAY</label>
                            <input type="text" class="form-control" id="max_perhari" name="max_perhari"
                                placeholder="Input Max Cost Per Day">

                                 <div class="m-3 text-end">
                            <a href="{{ route('vehicle_type.index') }}" class="btn btn-danger me-3">Cancel</a>
                            <button type="button" class="btn btn-success" id="btnSimpan">Save New {{$title}} </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function () {

            var frm = document.getElementById('frm');
            var btnSimpan = document.getElementById('btnSimpan');
            var jenis = document.getElementById('jenis');
            var perjam_pertama = document.getElementById('perjam_pertama');
            var perjam_berikutnya = document.getElementById('perjam_berikutnya');
            var max_perhari = document.getElementById('max_perhari');
           

            btnSimpan.addEventListener('click', function () {

                if (jenis.value.trim() == '') {
                    jenis.focus();
                    alert("Vehicle Type cannot be empty!");
                }

                else if (perjam_pertama.value.trim() == '') {
                    perjam_pertama.focus();
                    alert("First Hour Charges cannot be empty!");
                }

                else if (perjam_berikutnya.value.trim() == '') {
                    perjam_berikutnya.focus();
                    alert("Next Hourly CHarges cannot be empty!");
                }

                else if (max_perhari.value.trim() == '') {
                    max_perhari.focus();
                    alert("Max Cost Per Day cannot be empty!");
                }


                else {
                    frm.submit();
                }

            });

        });
    </script>
</div>