<div class="row">
    <div class="col-12">
        <div class="card mb-4">
            <div class="card-header pb-0">
                <h6 class="text-uppercase text-primary font-weight-bolder">{{ $title }} DATA</h6>
            </div>
            <div class="card-body px-0 pt-0 pb-2">
                <div class="table-responsive p-0">
                    <table class="table align-items-center justify-content-center mb-0">
                        <thead>
                            <tr>
                                <th class="text-uppercase text-primary text-xxs font-weight-bolder text-center opacity-7">NO.</th>
                                <th class="text-uppercase text-primary text-xxs font-weight-bolder text-center opacity-7 ps-2">LOCATION NAME</th>
                                <th class="text-uppercase text-primary text-xxs font-weight-bolder text-center opacity-7 ps-2">MAX MOTORCYCLE</th>
                                <th class="text-uppercase text-primary text-xxs font-weight-bolder text-center opacity-7 ps-2">MAX CAR</th>
                                <th class="text-uppercase text-primary text-xxs font-weight-bolder text-center opacity-7 ps-2">MAX TRUCK/BUS/OTHER</th>

                        </thead>
                        <tbody>
                            @foreach ($datas as $nmr => $data)
              <tr>
                <td>
                <p class="text-sm font-weight-bold text-center mb-o">{{ $nmr + 1 }}
                </td>
                <td class="text-center">
                   <p class="text-sm font-weight-bold text-center mb-o">{{ $data->location_name }}</p>
                </td>
                <td class="text-center">
                   <p class="text-sm font-weight-bold text-center mb-o">{{ $data->max_motorcycle }}</p>
                </td>
                  <td class="text-center">
                   <p class="text-sm font-weight-bold text-center mb-o">{{ $data->max_car }}</p>
                </td>
                <td class="text-center">
                   <p class="text-sm font-weight-bold text-center mb-o">{{ $data->max_other}}</p>
                </td>
              
                <td>
                  <a href="{{ route('location.edit', $data->id) }}" title="Edit">
                    <i class="fas fa-edit" style="color: rgb(194, 228, 96);"></i>
                  </a>

                  <form action="{{ route('location.destroy', $data->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="border-0 bg-transparent" title="Delete">
                      <i class="fa-solid fa-trash" style="color: rgb(226, 19, 31);"></i>
                    </button>
                  </form>
                </td>
              </tr>
              @endforeach
                              
           
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>