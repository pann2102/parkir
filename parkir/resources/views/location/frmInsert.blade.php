<div class="row">
    <div class="col-12">
        <div class="card mb-4">
            <div class="card-header pb-0">
                <h6>Input {{ $title }} Data</h6>
            </div>
            <div class="card-body px-0 pt-0 pb-2">

                <form action="{{ route('location.store') }}" method="POST" enctype="multipart/form-data" id="frm">

                    @csrf

                    <div class="table-responsive p-0">
                        <div class="mb-3">
                            <label for="Judul" class="form-label">LOCATION NAME</label>
                            <input type="text" class="form-control" id="location_name" name="location_name"
                                placeholder="Input Location Name">
                        </div>

                        <div class="mb-3">
                            <label for="Judul" class="form-label">MAX MOTORCYCLE</label>
                            <input type="text" class="form-control" id="max_motorcycle" name="max_motorcycle"
                                placeholder="Input Max Motorcycle">
                        </div>

                        <div class="mb-3">
                            <label for="Judul" class="form-label">MAX CAR</label>
                            <input type="text" class="form-control" id="max_car" name="max_car"
                                placeholder="Input Max Car">
                        </div>
  
                        <div class="mb-3">
                            <label for="Judul" class="form-label">MAX TRUCK/BUS/OTHER</label>
                            <input type="text" class="form-control" id="max_other" name="max_other"
                                placeholder="Input Max Truck/Bus/Other">

                                 <div class="m-3 text-end">
                            <a href="{{ route('location.index') }}" class="btn btn-danger me-3">Cancel</a>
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
            var location_name = document.getElementById('location_name');
            var max_motorcycle = document.getElementById('max_motorcycle');
            var max_car = document.getElementById('max_car');
            var max_other = document.getElementById('max_other');
           

            btnSimpan.addEventListener('click', function () {

                if (location_name.value.trim() == '') {
                    location_name.focus();
                    alert("Name Location cannot be empty!");
                }

                else if (max_motorcycle.value.trim() == '') {
                    max_motorcycle.focus();
                    alert("Max Motorcycle cannot be empty!");
                }

                else if (max_car.value.trim() == '') {
                    max_car.focus();
                    alert("Max Car cannot be empty!");
                }

                else if (max_other.value.trim() == '') {
                    max_other.focus();
                    alert("Max Truck/Bus/Other Number cannot be empty!");
                }


                else {
                    frm.submit();
                }

            });

        });
    </script>
</div>