<x-app-layout>
    <x-slot name="header">{{__('Manage Customer') }}</x-slot>
    <x-slot name="subHeader">{{__('You can manage   your customer and register new customer here. ') }}</x-slot>

    <div class="nk-block">
        <div class="row g-gs">
            <div class="col-md-16">
                <div class= "card">
                    <div class="card-inner">
                        <span style="float: right">
                            <button class="btn btn-primary btn-round" data-bs-toggle="modal" data-bs-target="#registration">
                                <em class="icon ni ni-plus-circle"></em>&ensp;
                                Register New Customer
                            </button>
                        </span>
                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif
                        <table class="datatable-init table table-bordered table-hover">
                            <thead>
                                <tr style="cursor: pointer">
                                <th width="20">#</th>
                                <th>Customer Name</th>
                                <th>Phone Number</th>
                                <th>Email Address</th>
                                <th>Complete Address</th>
                                <th width="100">Action</th>
                            </tr>
                            </thead>
                            <tbody>
                                @foreach ($customers as $data)
                                <tr style="cursor:pointer">
                                    <td>{{ $loop->iteration }}.</td>
                                    <td>{{$data->cus_first_name}} {{$data->cus_last_name}}</td>
                                    <td>{{$data->cus_phone_number}}</td>
                                    <td>{{$data->cus_email}}</td>
                                    <td>{{$data->cus_address}}, {{$data->cus_city}}, {{$data->cus_state}}, {{$data->cus_country}} {{$data->cus_postal_code}}</td>
                                    <td>
                                        <button class="btn btn-xs btn-block btn-light bg-white">
                                            <em class="icon edit ni ni-edit"></em>
                                        </button>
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

    <div class="modal fade" tabindex="-1" role="dialog" id="registration">
        <div class="modal-dialog modal-md">
            <div class="modal-content">
                <a href="#" class="close" data-bs-dismiss="modal">
                    <em class="icon ni ni-cross-sm"></em>
                </a>
                <div class="modal-body">
                    <h1 class="nk-block-title page-title">
                        Register New Customer
                    </h1>
                    <hr class="mt-2 mb-2">
                    {{--..--}}
                    <form action="{{ route('customer.save') }}" method="POST" autocomplete="off">
                        @csrf

                        <!--.FirstName.-->

                        <div class="row mt-2 align-center">
                            <div class="col-lg-3">
                                <div class="form-group">
                                    <label class="form-label" for="inp_fn">First Name <b
                                        class="text-danger">*</b></label>
                                    <span class="form-note">Specify the First Name here.</span>
                                </div>
                            </div>
                            <div class="col-lg-9">
                                <div class="form-control-wrap">
                                <div class="form-icon form-icon-right">
                                    <em class="icon ni ni-info"></em>
                                </div>
                                <input type="text" class="form-control" id="inp_fn" name="inp_fn"
                                    placeholder="Enter First Name here..." required>
                            </div>
                            </div>
                        </div>
                        
                        <!--.LastName.-->

                        <div class="row mt-2 align-center">
                            <div class="col-lg-3">
                                <div class="form-group">
                                    <label class="form-label" for="inp_ln">Last Name <b
                                        class="text-danger">*</b></label>
                                    <span class="form-note">Specify the Last Name here.</span>
                                </div>
                            </div>
                            <div class="col-lg-9">
                                <div class="form-control-wrap">
                                <div class="form-icon form-icon-right">
                                    <em class="icon ni ni-info"></em>
                                </div>
                                <input type="text" class="form-control" id="inp_ln" name="inp_ln"
                                    placeholder="Enter Last Name here..." required>
                            </div>
                            </div>
                        </div>

                        <!--.Email.-->
                        <div class="row mt-2 align-center">
                            <div class="col-lg-3">
                                <div class="form-group">
                                    <label class="form-label" for="inp_email">Email Address <b class="text-danger">*</b></label>
                                    <span class="form-note">Specify the Email here.</span>
                                </div>
                            </div>
                            <div class="col-lg-9">
                                <div class="form-control-wrap">
                                    <div class="form-icon form-icon-right">
                                        <em class="icon ni ni-mail"></em>
                                    </div>
                                    <input type="email" class="form-control" id="inp_email" name="inp_email" placeholder="Enter Email Address here..." required>
                                </div>
                            </div>
                        </div>

                        <!--.Phone.-->
                        <div class="row mt-2 align-center">
                            <div class="col-lg-3">
                                <div class="form-group">
                                    <label class="form-label" for="inp_phone">Phone Number</label>
                                    <span class="form-note">Specify the Phone Number.</span>
                                </div>
                            </div>
                            <div class="col-lg-9">
                                <div class="form-control-wrap">
                                    <div class="form-icon form-icon-right">
                                        <em class="icon ni ni-call"></em>
                                    </div>
                                    <input type="text" class="form-control" id="inp_phone" name="inp_phone" placeholder="Enter Phone Number here...">
                                </div>
                            </div>
                        </div>

                        <!--.Gender.-->

                        <div class="row mt-2 align-center">
                            <div class="col-lg-3">
                                <div class="form-group">
                                    <label class="form-label" for="inp_gender">Gender <b class="text-danger">*</b></label>
                                    <span class="form-note">Specify the Gender here.</span>
                                </div>
                            </div>
                            <div class="col-lg-9">

                                <select class="form-select" name="inp_gender">
                                    <option value="" data-select2-id="3" style="text-transform: uppercase !important;">-- SELECT GENDER --</option>
                                    <option value="male" data-select2-id="16">Male</option>
                                    <option value="female" data-select2-id="16">Female</option>
                                </select>
                            </div>
                        </div>

                        <div class="row mt-2 align-center">
                            <div class="col-lg-3">
                                <div class="form-group">
                                    <label class="form-label" for="inp_region">Region<b class="text-danger">*</b></label>
                                    <span class="form-note">Specify the Region here.</span>
                                </div>
                            </div>
                            <div class="col-lg-9">

                                <select class="form-control" name="inp_region" id="inp_region">
                                    <option value="" data-select2-id="3" style="text-transform: uppercase !important;">-- SELECT REGION --</option>
                                </select>
                            </div>
                        </div>

                        <div class="row mt-2 align-center">
                            <div class="col-lg-3">
                                <div class="form-group">
                                    <label class="form-label" for="inp_province">Province<b class="text-danger">*</b></label>
                                    <span class="form-note">Specify the Province here.</span>
                                </div>
                            </div>
                            <div class="col-lg-9">

                                <select class="form-control" name="inp_province" id="inp_province">
                                    <option value="" data-select2-id="3" style="text-transform: uppercase !important;">-- SELECT PROVINCE --</option>
                                </select>
                            </div>
                        </div>

                        <div class="row mt-2 align-center">
                            <div class="col-lg-3">
                                <div class="form-group">
                                    <label class="form-label" for="inp_citymun">City/Municipality<b class="text-danger">*</b></label>
                                    <span class="form-note">Specify the City/Municipality here.</span>
                                </div>
                            </div>
                            <div class="col-lg-9">

                                <select class="form-select" name="inp_citymun" id="inp_citymun">
                                    <option value="" data-select2-id="4" style="text-transform: uppercase !important;">-- SELECT CITY/MUNICIPALITY --</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="row mt-2 align-center">
                            <div class="col-lg-3">
                                <div class="form-group">
                                    <label class="form-label" for="inp_barangay">Barangay<b class="text-danger">*</b></label>
                                    <span class="form-note">Specify the Barangay here.</span>
                                </div>
                            </div>
                            <div class="col-lg-9">

                                <select class="form-select" name="inp_barangay" id="inp_barangay">
                                    <option value="" data-select2-id="3" style="text-transform: uppercase !important;">-- SELECT BARANGAY --</option>
                                </select>
                            </div>
                        </div>

                        <div class="row mt-2 align-center">
                            <div class="col-lg-3">
                                <div class="form-group">
                                    <label class="form-label" for="inp_pc">Postal Code<b class="text-danger">*</b></label>
                                    <span class="form-note">Specify the Postal Code here.</span>
                                </div>
                            </div>
                            <div class="col-lg-9">
                                <div class="form-control-wrap">
                                <div class="form-icon form-icon-right">
                                    <em class="icon ni ni-info"></em>
                                </div>
                                <input type="number" required pattern="[0-9]" class="form-control" id="inp_pc" name="inp_pc"
                                    placeholder="Enter Postal Code here..." required>
                            </div>
                            </div>
                        </div>

                        

                        <div class="col-lg-5">
                        </div>
                        <div class="col-lg-7" style="float: right">
                            <hr>
                        </div>

                        <div class="col-lg-5">
                        </div>
                        <div class=" col-lg-7 justify-end" style="float: right">
                            <hr>
                            <div class="form-group mt-2 mb-2 justify-end">
                                <button type="reset" class="btn btn-light bg-white mx-3">
                                    <em class="icon ni ni-repeat"></em>&nbsp;
                                    Reset</button>
                                 <button type="submit" class="btn btn-light bg-white">
                                    <em class="icon ni ni-save"></em>&nbsp;
                                    Submit Record</button>
                            </div>
                        </div>

                        

                    </form>
                </div>
            </div>
        </div>
    </div>
    @include('pages.customers.address')
</x-app-layout>