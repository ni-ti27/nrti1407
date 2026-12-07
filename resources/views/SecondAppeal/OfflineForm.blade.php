<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>First Form Submission</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>

    <style>
        .mainContainer {
            border-top: none;
        }

        /* Helper text under inputs: keeps columns aligned */
        .form-text {
            font-size: 12px;
            color: blue;
            line-height: 1.4;
            margin-top: 4px;
        }

        /* Bootstrap 5 only shows .invalid-feedback when it follows an .is-invalid sibling */
        .form-group .is-invalid ~ .invalid-feedback {
            display: block;
        }
    </style>
</head>

<body>
@include('UsersView.header')
<div class="container mt-5" style="margin-top: 0 !important">
    <div class="mainContainer row justify-content-center">
        <div class="col-md-10" style="margin: 20px 20px">
            <h4>Second Appeal Form (Offline Request)</h4><br>
            @if(Session::has('success'))
                <div class="alert alert-success text-center">
                    {{ Session::get('success') }}
                </div>
            @endif

            @if(Session::has('warning'))
                <div class="alert alert-warning text-center">
                    {{ Session::get('warning') }}
                </div>
            @endif

            @if(Session::has('error'))
                <div class="alert alert-danger text-center">
                    {{ Session::get('error') }}
                </div>
            @endif

            <form name="sa-offline" id="sa-offline" method="post" enctype="multipart/form-data" action="{{ route('secondAppealOfflineSave') }}" novalidate>
            @csrf

            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <h5 class="card-header">Public Authority Details:</h5>
                        <div class="card-body">
                            <div class="row justify-content-center">
                                <div class="form-group col-md-4 mb-2">
                                    <label for="applied_dept">Select Department/Public Authority<span class="text-danger">*</span></label>
                                    <select name="applied_dept" class="form-control" id="applied_dept">
                                        <option value="">Select Department</option>
                                        @foreach ($deptData as $id => $department)
                                            <option value="{{ $department->dept_code }}" {{ old('applied_dept') == $department->dept_code ? 'selected' : '' }}>
                                                {{ $department->department }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('applied_dept')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                <div class="form-group col-md-4 mb-2">
                                    <label for="applied_subdept">Select Office<span class="text-danger">*</span></label>
                                    <select name="applied_subdept" class="form-control" id="applied_subdept">
                                        <option value="">Select Office</option>
                                    </select>
                                    @error('applied_subdept')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                <div class="form-group col-md-4 mb-2">
                                    <label for="applied_office">Select Sub Office<span class="text-danger">*</span></label>
                                    <select name="applied_office" class="form-control" id="applied_office">
                                        <option value="">Select Sub Office</option>
                                    </select>
                                    @error('applied_office')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <br>

            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <h5 class="card-header">Personal Details of RTI Applicant</h5>
                        <div class="card-body">
                            <div class="row justify-content-center">
                                <div class="form-group col-md-6 mb-2">
                                    <label for="name">Applicant Name<span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="name" id="name" placeholder="Firstname Lastname">
                                </div>

                                <div class="form-group col-md-6 mb-2">
                                    <label for="gender">Gender<span class="text-danger">*</span></label>
                                    <select class="form-control" name="gender" id="gender">
                                        <option value="male">Male</option>
                                        <option value="female">Female</option>
                                        <option value="other">Other</option>
                                    </select>
                                </div>
                            </div>

                            <div class="row justify-content-center">
                                <label for="address_line1">Address<span class="text-danger">*</span></label>
                                <div class="form-group col-md-4 mb-2">
                                    <input type="text" class="form-control" name="address_line1" id="address_line1" placeholder="Address Line 1">
                                </div>
                                <div class="form-group col-md-4 mb-2">
                                    <input type="text" class="form-control" name="address_line2" id="address_line2" placeholder="Address Line 2">
                                </div>
                                <div class="form-group col-md-4 mb-2">
                                    <input type="text" class="form-control" name="address_line3" id="address_line3" placeholder="Address Line 3">
                                </div>
                            </div>

                            <div class="row justify-content-center">
                                <div class="form-group col-md-4 mb-2">
                                    <label for="pincode">Pincode<span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="pincode" id="pincode" placeholder="Pin Code">
                                </div>
                                <div class="form-group col-md-4 mb-2">
                                    <label for="country">Country</label>
                                    <select class="form-control @error('country') is-invalid @enderror" name="country" id="country">
                                        <option value="1">India</option>
                                    </select>
                                </div>
                                <div class="form-group col-md-4 mb-2">
                                    <label for="state">State<span class="text-danger">*</span></label>
                                    <select name="state" class="form-control" id="state">
                                        <option value="6">Goa</option>
                                        <option value="0">Other</option>
                                    </select>
                                </div>
                            </div>

                            <div class="row justify-content-center">
                                <div class="form-group col-md-4 mb-2">
                                    <label for="district">District<span class="text-danger">*</span></label>
                                    <select class="form-control @error('district') is-invalid @enderror" name="district" id="district">
                                        <option value="">Select District</option>
                                    </select>
                                    @error('district')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                <div class="form-group col-md-4 mb-2">
                                    <label for="taluka">Taluka<span class="text-danger">*</span></label>
                                    <select class="form-control @error('taluka') is-invalid @enderror" name="taluka" id="taluka">
                                        <option value="">Select Taluka</option>
                                    </select>
                                    @error('taluka')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                <div class="form-group col-md-4 mb-2">
                                    <label for="village">Village<span class="text-danger">*</span></label>
                                    <select class="form-control @error('village') is-invalid @enderror" name="village" id="village">
                                        <option value="">Select Village</option>
                                    </select>
                                    @error('village')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="row justify-content-center">
                                <div class="form-group mb-2 col-md-4">
                                    <label for="phone_no">Phone Number</label>
                                    <input type="text" class="form-control" name="phone_no" id="phone_no" placeholder="0832 2347874">
                                </div>

                                <div class="form-group mb-2 col-md-4">
                                    <label for="mobile_no">Mobile Number<span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="mobile_no" id="mobile_no" placeholder="+91 9865478864">
                                </div>

                                <div class="form-group mb-2 col-md-4">
                                    <label for="email_id">Email Address<span class="text-danger">*</span></label>
                                    <input type="email" class="form-control" name="email_id" id="email_id">
                                </div>
                            </div>

                            <div class="row justify-content-center">
                                <div class="form-group col-md-4 mb-2">
                                    <label for="origin_country">Citizenship</label>
                                    <input type="text" readonly class="form-control" name="origin_country" id="origin_country" value="Indian" placeholder="Bharat">
                                </div>

                                <div class="form-group col-md-4 mb-2">
                                    <label>Education<span class="text-danger">*</span></label>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="edu_status" id="edu_status1" value="1">
                                        <label class="form-check-label" for="edu_status1">Educated</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="edu_status" id="edu_status2" value="0">
                                        <label class="form-check-label" for="edu_status2">Non-Educated</label>
                                    </div>
                                </div>

                                <div class="form-group col-md-4 mb-2">
                                    <label>Is Applicant Below Poverty Line?<span class="text-danger">*</span></label>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="is_bpl" id="is_not_bpl" value="0">
                                        <label class="form-check-label" for="is_not_bpl">No</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="is_bpl" id="is_bpl" value="1">
                                        <label class="form-check-label" for="is_bpl">Yes</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <br>

            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <h5 class="card-header">Details of RTI Application</h5>
                        <div class="card-body">
                            <div class="row justify-content-center">
                                <div class="form-group col-md-6 mb-2">
                                    <label for="reg_no">RTI Request Registration Number<span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="reg_no" id="reg_no" placeholder="Requested Registration Number">
                                    @error('reg_no')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="form-group col-md-6 mb-2">
                                    <label for="reg_date">RTI Request Filed on (Date)<span class="text-danger">*</span></label>
                                    <input type="date" class="form-control reservationdate" name="reg_date" id="reg_date" data-toggle="datetimepicker" max="{{ date('Y-m-d') }}">
                                    @error('reg_date')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            <br>
                            <div class="row justify-content-center">
                                <div class="form-group col-md-6 mb-2">
                                    <label for="pio_name">PIO Name<span class="text-danger">*</span></label>
                                    <select class="form-control @error('pio_name') is-invalid @enderror" name="pio_name" id="pio_name">
                                        <option value="">Select Pio User</option>
                                    </select>
                                    @error('pio_name')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="form-group col-md-6 mb-2">
                                    <label for="pio_address">PIO Address</label>
                                    <select class="form-control @error('pio_address') is-invalid @enderror" name="pio_address" id="pio_address">
                                        <option value="">Select Pio User</option>
                                    </select>
                                    @error('pio_address')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            <br>
                            <div class="row justify-content-center">
                                <div class="form-group col-md-6 mb-2">
                                    <label for="pio_response_display">Nature of Response of PIO (Ground for Appeal)<span class="text-danger">*</span></label>
                                    <select name="pio_response_display" class="form-control" id="pio_response_display">
                                        <option value="">Select Response</option>
                                        @foreach ($natureOfResponse as $id => $resp)
                                            <option value="{{ $resp->id }}" data-reason="{{ $resp->reason }}" {{ old('pio_response_display') == $resp->id ? 'selected' : '' }}>
                                                {{ $resp->reason }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('pio_response_display')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                <div class="form-group col-md-6 mb-2">
                                    <label for="pio_reply_document">
                                        Copy of Reply of PIO (Only Pdf)<span class="text-danger" id="pio_reply_star">*</span>
                                    </label>
                                    <input type="file" class="form-control @error('pio_reply_document') is-invalid @enderror" name="pio_reply_document" id="pio_reply_document">
                                    @error('pio_reply_document')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                    <div class="form-text">File Type: PDF; File Size: Max 5MB</div>
                                </div>
                            </div>
                            <br>
                            <div class="row justify-content-center">
                                <div class="form-group col-md-6 mb-2">
                                    <label for="rti_application_doc">Copy of RTI Application (Only Pdf)<span class="text-danger">*</span></label>
                                    <input type="file" class="form-control @error('rti_application_doc') is-invalid @enderror" name="rti_application_doc" id="rti_application_doc">
                                    @error('rti_application_doc')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                    <div class="form-text">File Type: PDF; File Size: Max 5MB</div>
                                </div>
                            </div>

                            <br>
                            <div class="row justify-content-center">
                                <div class="form-group col-md-8 mb-2">
                                    <label for="user_text">Requested Text<span class="text-danger">*</span></label>
                                    <textarea class="form-control" name="user_text" id="user_text" style="height: 180px"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <br>

            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <h5 class="card-header">Details of First Appeal Application</h5>
                        <div class="card-body">
                            <div class="row justify-content-center">
                                <div class="form-group col-md-6 mb-2">
                                    <label for="fa_reg_no">RTI First Appeal Registration Number<span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="fa_reg_no" id="fa_reg_no" placeholder="Requested Registration Number">
                                </div>
                                <div class="form-group col-md-6 mb-2">
                                    <label for="fa_reg_date">RTI FA Request Filed on (Date)<span class="text-danger">*</span></label>
                                    <input type="date" class="form-control" name="fa_reg_date" id="fa_reg_date" data-toggle="datetimepicker" max="{{ date('Y-m-d') }}">
                                </div>
                            </div>
                            <br>
                            <div class="row justify-content-center">
                                <div class="form-group col-md-6 mb-2">
                                    <label for="faa_name">FAA User Name<span class="text-danger">*</span></label>
                                    <select class="form-control @error('faa_name') is-invalid @enderror" name="faa_name" id="faa_name">
                                        <option value="">Select FAA User</option>
                                    </select>
                                    @error('faa_name')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="form-group col-md-6 mb-2">
                                    <label for="faa_address">FAA User Address<span class="text-danger">*</span></label>
                                    <select class="form-control @error('faa_address') is-invalid @enderror" name="faa_address" id="faa_address">
                                        <option value="">Select FAA User</option>
                                    </select>
                                    @error('faa_address')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            <br>
                            <div class="row justify-content-center">
                                <div class="form-group col-md-6 mb-2">
                                    <label for="fa_application_doc">Copy of First Appeal Application (Only Pdf)<span class="text-danger">*</span></label>
                                    <input type="file" class="form-control @error('fa_application_doc') is-invalid @enderror" name="fa_application_doc" id="fa_application_doc">
                                    @error('fa_application_doc')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                    <div class="form-text">File Type: PDF; File Size: Max 5MB</div>
                                </div>
                            </div>
                            <br>
                            <div class="row justify-content-center">
                                <div class="form-group col-md-8 mb-2">
                                    <label for="faa_requested_text">Requested Text<span class="text-danger">*</span></label>
                                    <textarea class="form-control" name="faa_requested_text" id="faa_requested_text" style="height: 140px"></textarea>
                                </div>
                            </div>
                            <br>
                        </div>
                    </div>
                </div>
            </div>
            <br>

            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <h5 class="card-header">Second Appeal Details</h5>
                        <div class="card-body">
                            <div class="row justify-content-center">
                                <div class="form-group col-md-5 mb-3">
                                    <label for="faa_resp_dropdown">Nature of Response of FAA (Ground for Appeal)<span class="text-danger">*</span></label>
                                    <select class="form-control @error('faa_resp_dropdown') is-invalid @enderror" name="faa_resp_dropdown" id="faa_resp_dropdown">
                                        <option value="">Select Response</option>
                                        <option value="1" {{ old('faa_resp_dropdown') == '1' ? 'selected' : '' }}>Refused access to the Information Requested</option>
                                        <option value="2" {{ old('faa_resp_dropdown') == '2' ? 'selected' : '' }}>No Response within the Time Limit</option>
                                        <option value="3" {{ old('faa_resp_dropdown') == '3' ? 'selected' : '' }}>Unreasonable Amount of Fee is Required to Pay</option>
                                        <option value="4" {{ old('faa_resp_dropdown') == '4' ? 'selected' : '' }}>Provided Incomplete, Misleading or False Information</option>
                                        <option value="5" {{ old('faa_resp_dropdown') == '5' ? 'selected' : '' }}>Any Other Ground</option>
                                    </select>
                                    @error('faa_resp_dropdown')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                <div class="form-group col-md-5 mb-3">
                                    <label for="sa_application_doc">
                                        Copy of Reply of FA (Only Pdf)<span class="text-danger" id="faa_reply_star">*</span>
                                    </label>
                                    <input type="file" class="form-control @error('sa_application_doc') is-invalid @enderror" name="sa_application_doc" id="sa_application_doc">
                                    @error('sa_application_doc')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                    <div class="form-text">File Type: PDF; File Size: Max 5MB</div>
                                </div>
                            </div>

                            <div class="row justify-content-center">
                                <div class="form-group col-md-5 mb-3">
                                    <label for="sa_document1">Supporting Document 1</label>
                                    <input type="file" class="form-control @error('sa_document1') is-invalid @enderror" name="sa_document1" id="sa_document1">
                                    @error('sa_document1')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                    <div class="form-text">File Type: PDF, DOC, DOCX, TXT, XLS, XLSX, JPG or JPEG; File Size: Max 5MB</div>
                                </div>
                                <div class="form-group col-md-5 mb-3">
                                    <label for="sa_document2">Supporting Document 2</label>
                                    <input type="file" class="form-control @error('sa_document2') is-invalid @enderror" name="sa_document2" id="sa_document2">
                                    @error('sa_document2')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                    <div class="form-text">File Type: PDF, DOC, DOCX, TXT, XLS, XLSX, JPG or JPEG; File Size: Max 5MB</div>
                                </div>
                            </div>

                            <div class="row justify-content-center">
                                <div class="form-group col-md-5 mb-3">
                                    <label for="sa_document1_supporting_text">Supporting Text for Document 1</label>
                                    <textarea style="height: 100px" class="form-control @error('sa_document1_supporting_text') is-invalid @enderror" maxlength="3000" name="sa_document1_supporting_text" id="sa_document1_supporting_text">{{ old('sa_document1_supporting_text') }}</textarea>
                                    @error('sa_document1_supporting_text')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                    <div class="form-text">Only alphabets A-Z a-z, numbers 0-9 and special characters , . - _ ( ) / @ : &amp; \ % are allowed.</div>
                                </div>
                                <div class="form-group col-md-5 mb-3">
                                    <label for="sa_document2_supporting_text">Supporting Text for Document 2</label>
                                    <textarea style="height: 100px" class="form-control @error('sa_document2_supporting_text') is-invalid @enderror" maxlength="3000" name="sa_document2_supporting_text" id="sa_document2_supporting_text">{{ old('sa_document2_supporting_text') }}</textarea>
                                    @error('sa_document2_supporting_text')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                    <div class="form-text">Only alphabets A-Z a-z, numbers 0-9 and special characters , . - _ ( ) / @ : &amp; \ % are allowed.</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <br>

            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <h5 class="card-header">Applicant Personal Information</h5>
                        <div class="card-body">
                            <div class="row justify-content-center">
                                <div class="form-group col-md-5 mb-3">
                                    <label for="id_proof">Id Proof<span class="text-danger">*</span></label>
                                    <select class="form-control @error('id_proof') is-invalid @enderror" name="id_proof" id="id_proof">
                                        <option value="">Select Document</option>
                                        {{-- <option value="1" {{ old('id_proof') == '1' ? 'selected' : '' }}>Aadhar Card</option> --}}
                                        <option value="2" {{ old('id_proof') == '2' ? 'selected' : '' }}>Pan Card</option>
                                        <option value="3" {{ old('id_proof') == '3' ? 'selected' : '' }}>Driving Licence</option>
                                        <option value="4" {{ old('id_proof') == '4' ? 'selected' : '' }}>Ration Card</option>
                                        <option value="5" {{ old('id_proof') == '5' ? 'selected' : '' }}>Govt. Id Card (if any)</option>
                                        <option value="6" {{ old('id_proof') == '6' ? 'selected' : '' }}>Other</option>
                                    </select>
                                    @error('id_proof')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="form-group col-md-5 mb-3">
                                    <label for="id_proof_file">ID Proof File<span class="text-danger">*</span></label>
                                    <input type="file" class="form-control @error('id_proof_file') is-invalid @enderror" name="id_proof_file" id="id_proof_file">
                                    @error('id_proof_file')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                    <div class="form-text">File Type: PDF, JPG or JPEG; File Size: Max 2MB</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <br>

            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <h5 class="card-header">Declaration<span class="text-danger">*</span></h5>
                        <div class="card-body">
                            <div class="row justify-content-center">
                                <div class="col-md-7 mb-2">
                                    <div class="form-check">
                                        <input type="checkbox" id="declaration" name="declaration" class="form-check-input" onclick="checkSubmit()">
                                        <label class="form-check-label" for="declaration">The Information as provided above is true to the best of my knowledge</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <br>
            <x-captcha />
            <div class="row justify-content-center">
                <button type="submit" id="submit_button" name="submit_button" class="btn btn-dark btn-block" disabled>Submit</button>
            </div>
            </form>
            <br>
        </div>
    </div>
</div>
<br>

<script type="text/javascript">

function checkSubmit()
{
    let declarationCheckBox = document.querySelector('#declaration');
    let submit_button = document.querySelector('#submit_button');

    submit_button.disabled = !declarationCheckBox.checked;
}

$(document).ready(function () {

    /* ------------------------------------------------------------------
     * Conditional mandatory logic
     * - PIO response = "No Response within the time limit" -> PIO reply copy optional
     * - FAA response = "No Response within the Time Limit" (value 2) -> FA reply copy optional
     * ------------------------------------------------------------------ */
    function isPioNoResponse() {
        var $opt = $('#pio_response_display option:selected');
        if ($('#pio_response_display').val() === '') {
            return false;
        }
        var reason = ($opt.data('reason') || $opt.text() || '').toString().toLowerCase();
        return reason.indexOf('no response') !== -1;
    }

    function isFaaNoResponse() {
        return $('#faa_resp_dropdown').val() === '2';
    }

    function updateRequiredMarks() {
        var pioOptional = isPioNoResponse();
        var faaOptional = isFaaNoResponse();

        $('#pio_reply_star').toggleClass('d-none', pioOptional);
        $('#faa_reply_star').toggleClass('d-none', faaOptional);

        // Clear any stale "required" error once the field is no longer mandatory.
        if (pioOptional) {
            $('#pio_reply_document').removeClass('is-invalid').next('.invalid-feedback').remove();
        }
        if (faaOptional) {
            $('#sa_application_doc').removeClass('is-invalid').next('.invalid-feedback').remove();
        }
    }

    $('#pio_response_display, #faa_resp_dropdown').on('change', updateRequiredMarks);
    updateRequiredMarks();

    /* ------------------------------------------------------------------
     * Cascading dropdowns
     * ------------------------------------------------------------------ */
    $('select[name="applied_dept"]').on('change', function () {
        populateSubDeptDropdown();
    });

    $('select[name="applied_subdept"]').on('change', function () {
        populateOfficeDropdown();
    });

    populateSubDeptDropdown();
    populateDistrictDropdown();

    $('select[name="state"]').on('change', function () {
        populateDistrictDropdown();
    });

    $('select[name="district"]').on('change', function () {
        populateTalukaDropdown();
    });

    $('select[name="taluka"]').on('change', function () {
        populateVillageDropdown();
    });

    $('select[name="applied_subdept"]').on('change', function () {
        populatePioDropdown();
        populateFaaDropdown();
    });

    function populateSubDeptDropdown() {
        var deptId = $('select[name="applied_dept"]').val();
        if (deptId) {
            $.ajax({
                url: '/subDeptDropdown/' + deptId,
                type: "GET",
                dataType: "json",
                success: function (data) {
                    var oldSubDept = '{{ old("applied_subdept") }}';
                    $('select[name="applied_subdept"]').empty();
                    $.each(data, function (key, value) {
                        var option = $('<option value="' + value.office_code + '">' + value.department + '</option>');
                        if (value.office_code == oldSubDept) {
                            option.prop('selected', true);
                        }
                        $('select[name="applied_subdept"]').append(option);
                    });
                    populateOfficeDropdown();
                }
            });
        } else {
            var subDeptSelect = $('select[name="applied_subdept"]');
            subDeptSelect.empty().append('<option value="">Select Office</option>');
        }
    }

    function populatePioDropdown() {
        var deptId = $('select[name="applied_dept"]').val();
        var subDeptId = $('select[name="applied_subdept"]').val();

        $.ajax({
            url: '/pioDropdown/' + deptId + '/' + subDeptId,
            type: "GET",
            dataType: "json",
            success: function (data) {
                var oldPioname = '{{ old("pio_name") }}';
                $('select[name="pio_name"]').empty();
                $('select[name="pio_address"]').empty();

                $.each(data, function (key, value) {
                    var option = $('<option value="' + value.id + '">' + value.name + '</option>');
                    var addoption = $('<option value="' + value.id + '">' + value.address1 + '</option>');
                    if (value.name == oldPioname) {
                        option.prop('selected', true);
                    }
                    $('select[name="pio_name"]').append(option);
                    $('select[name="pio_address"]').append(addoption);
                });
            }
        });
    }

    function populateFaaDropdown() {
        var deptId = $('select[name="applied_dept"]').val();
        var subDeptId = $('select[name="applied_subdept"]').val();

        $.ajax({
            url: '/faaDropdown/' + deptId + '/' + subDeptId,
            type: "GET",
            dataType: "json",
            success: function (data) {
                var oldFaaname = '{{ old("faa_name") }}';

                $('select[name="faa_name"]').empty();
                $('select[name="faa_address"]').empty();
                $.each(data, function (key, value) {
                    var option = $('<option value="' + value.id + '">' + value.name + '</option>');
                    var addoption = $('<option value="' + value.id + '">' + value.address1 + '</option>');
                    if (value.name == oldFaaname) {
                        option.prop('selected', true);
                    }
                    $('select[name="faa_name"]').append(option);
                    $('select[name="faa_address"]').append(addoption);
                });
            }
        });
    }

    function populateOfficeDropdown() {
        var deptId = $('select[name="applied_dept"]').val();
        var subDeptId = $('select[name="applied_subdept"]').val();
        if (subDeptId) {
            $.ajax({
                url: '/officeDropdown/' + deptId + '/' + subDeptId,
                type: "GET",
                dataType: "json",
                success: function (data) {
                    var oldOffice = '{{ old("applied_office") }}';
                    $('select[name="applied_office"]').empty();
                    $.each(data, function (key, value) {
                        var option = $('<option value="' + value.suboffice_code + '">' + value.department + '</option>');
                        if (value.suboffice_code == oldOffice) {
                            option.prop('selected', true);
                        }
                        $('select[name="applied_office"]').append(option);
                    });
                    populatePioDropdown();
                    populateFaaDropdown();
                }
            });
        } else {
            $('select[name="applied_office"]').append('<option value="0">Sub Office</option>');
        }
    }

    function populateDistrictDropdown() {
        var stateId = $('select[name="state"]').val();
        if (stateId == 0) {
            var district = $('select[name="district"]');
            district.empty().append('<option value="0">Others</option>');
            populateTalukaDropdown();
        } else if (stateId) {
            $.ajax({
                url: '/districtDropdown/' + stateId,
                type: "GET",
                dataType: "json",
                success: function (data) {
                    var oldDistrict = '{{ old("district") }}';
                    $('select[name="district"]').empty();
                    $.each(data, function (key, value) {
                        var option = $('<option value="' + value.id + '">' + value.name + '</option>');
                        if (value.id == oldDistrict) {
                            option.prop('selected', true);
                        }
                        $('select[name="district"]').append(option);
                    });
                    populateTalukaDropdown();
                }
            });
        } else {
            var district = $('select[name="district"]');
            district.empty().append('<option value="">Select District</option>');
        }
    }

    function populateTalukaDropdown() {
        var districtId = $('select[name="district"]').val();
        if (districtId == 0) {
            var taluka = $('select[name="taluka"]');
            taluka.empty().append('<option value="0">Others</option>');
            populateVillageDropdown();
        } else if (districtId) {
            $.ajax({
                url: '/talukaDropdown/' + districtId,
                type: "GET",
                dataType: "json",
                success: function (data) {
                    var oldTaluka = '{{ old("taluka") }}';
                    $('select[name="taluka"]').empty();
                    $.each(data, function (key, value) {
                        var option = $('<option value="' + value.id + '">' + value.name + '</option>');
                        if (value.id == oldTaluka) {
                            option.prop('selected', true);
                        }
                        $('select[name="taluka"]').append(option);
                    });
                    populateVillageDropdown();
                }
            });
        } else {
            $('select[name="taluka"]').empty();
        }
    }

    function populateVillageDropdown() {
        var talukaId = $('select[name="taluka"]').val();
        if (talukaId == 0) {
            var village = $('select[name="village"]');
            village.empty().append('<option value="0">Others</option>');
        } else if (talukaId) {
            $.ajax({
                url: '/villageDropdown/' + talukaId,
                type: "GET",
                dataType: "json",
                success: function (data) {
                    var oldVillage = '{{ old("village") }}';
                    $('select[name="village"]').empty();
                    $.each(data, function (key, value) {
                        var option = $('<option value="' + value.id + '">' + value.name + '</option>');
                        if (value.id == oldVillage) {
                            option.prop('selected', true);
                        }
                        $('select[name="village"]').append(option);
                    });
                }
            });
        } else {
            $('select[name="village"]').empty();
        }
    }

    /* ------------------------------------------------------------------
     * Front-end validation
     * ------------------------------------------------------------------ */
    $('#submit_button').click(function (e) {
        e.preventDefault();

        $('.invalid-feedback').remove();
        $('.form-control').removeClass('is-invalid');
        $('.form-check-input').removeClass('is-invalid');

        let isValid = true;

        function showError(selector, message) {
            isValid = false;

            const field = $(selector);
            field.addClass('is-invalid');

            // Prevent duplicate error messages.
            if (field.next('.invalid-feedback').length === 0) {
                field.after(
                    $('<span>', {
                        class: 'invalid-feedback',
                        text: message
                    })
                );
            }
        }

        // Radio groups: one message after the last option of the group.
        function showGroupError(name, message) {
            isValid = false;

            const radios = $('input[name="' + name + '"]');
            radios.addClass('is-invalid');

            const group = radios.closest('.form-group');
            if (group.find('.invalid-feedback').length === 0) {
                group.append(
                    $('<span>', {
                        class: 'invalid-feedback d-block',
                        text: message
                    })
                );
            }
        }

        function validateRequired(selector, message) {
            if ($.trim($(selector).val()) === '') {
                showError(selector, message);
            }
        }

        function validateFile(selector, required, allowedExtensions,
                              maxSize, sizeMessage, extensionMessage,
                              requiredMessage) {

            const input = $(selector)[0];
            const file = input.files[0];

            if (!file) {
                if (required) {
                    showError(selector, requiredMessage);
                }
                return;
            }

            const extension = file.name
                .split('.')
                .pop()
                .toLowerCase();

            if (!allowedExtensions.includes(extension)) {
                showError(selector, extensionMessage);
            }

            // File size is measured in bytes.
            if (file.size > maxSize) {
                showError(selector, sizeMessage);
            }
        }

        // ---- Public Authority Details ----
        validateRequired('#applied_dept', 'Please select Department from the dropdown.');
        validateRequired('#applied_subdept', 'Please select Office from the dropdown.');
        validateRequired('#applied_office', 'Please select Sub Office from the dropdown.');

        // ---- Personal Details ----
        validateRequired('#name', 'Please enter Full Name.');
        validateRequired('#address_line1', 'Please enter Address 1.');
        validateRequired('#address_line2', 'Please enter Address 2.');
        validateRequired('#address_line3', 'Please enter Address 3.');
        validateRequired('#pincode', 'Please enter Pincode.');
        validateRequired('#mobile_no', 'Please enter Mobile Number.');
        validateRequired('#email_id', 'Please enter Email Id.');

        if ($('input[name="edu_status"]:checked').length === 0) {
            showGroupError('edu_status', 'Please select your Education Status.');
        }

        if ($('input[name="is_bpl"]:checked').length === 0) {
            showGroupError('is_bpl', 'Please select your Financial Status.');
        }

        // ---- Details of RTI Application ----
        validateRequired('#reg_no', 'Please enter Registration Number.');
        validateRequired('#reg_date', 'Please enter Registration Date.');
        validateRequired('#pio_name', 'Please select a PIO Name from the dropdown.');
        validateRequired('#pio_response_display', 'Please select Ground For Appeal for RTI Application.');

        // Copy of RTI Application: required, PDF, maximum 5 MB.
        validateFile(
            '#rti_application_doc',
            true,
            ['pdf'],
            5 * 1024 * 1024,
            'File size should not exceed 5 MB.',
            'Only PDF files are allowed.',
            'Please upload the copy of the RTI Application.'
        );

        // Copy of Reply of PIO: mandatory unless PIO response is "No Response within the time limit".
        // If a file is still uploaded in that case, its type and size are still checked.
        validateFile(
            '#pio_reply_document',
            !isPioNoResponse(),
            ['pdf'],
            5 * 1024 * 1024,
            'File size should not exceed 5 MB.',
            'Only PDF files are allowed.',
            'Please upload the copy of the PIO reply.'
        );

        validateRequired('#user_text', 'Please enter supported text for RTI Application.');

        // ---- Details of First Appeal Application ----
        validateRequired('#fa_reg_no', 'Please enter First Appeal Number.');
        validateRequired('#fa_reg_date', 'Please enter First Appeal Request Date.');
        validateRequired('#faa_name', 'Please select First Appeal User Name.');
        validateRequired('#faa_address', 'Please select First Appeal User Address.');

        // Copy of First Appeal Application: always mandatory, PDF, maximum 5 MB.
        validateFile(
            '#fa_application_doc',
            true,
            ['pdf'],
            5 * 1024 * 1024,
            'File size should not exceed 5 MB.',
            'Only PDF files are allowed.',
            'Please upload the copy of the First Appeal application.'
        );

        validateRequired('#faa_requested_text', 'Please enter Requested Text.');

        // ---- Second Appeal Details ----
        validateRequired('#faa_resp_dropdown', 'Please select a response from the dropdown.');

        // Copy of Reply of FA: mandatory unless FAA response is "No Response within the Time Limit".
        validateFile(
            '#sa_application_doc',
            !isFaaNoResponse(),
            ['pdf'],
            5 * 1024 * 1024,
            'File size should not exceed 5 MB.',
            'Only PDF files are allowed.',
            'Please upload the copy of the First Appeal reply.'
        );

        // Supporting Document 1 and 2: optional, maximum 5 MB.
        validateFile(
            '#sa_document1',
            false,
            ['pdf', 'doc', 'docx', 'txt', 'xls', 'xlsx', 'jpg', 'jpeg'],
            5 * 1024 * 1024,
            'Supporting Document 1 must not exceed 5 MB.',
            'Only PDF, DOC, DOCX, TXT, XLS, XLSX, JPG and JPEG files are allowed.',
            ''
        );

        validateFile(
            '#sa_document2',
            false,
            ['pdf', 'doc', 'docx', 'txt', 'xls', 'xlsx', 'jpg', 'jpeg'],
            5 * 1024 * 1024,
            'Supporting Document 2 must not exceed 5 MB.',
            'Only PDF, DOC, DOCX, TXT, XLS, XLSX, JPG and JPEG files are allowed.',
            ''
        );

        // Supporting text is required only when a document is uploaded.
        if (
            $('#sa_document1')[0].files.length > 0 &&
            $.trim($('#sa_document1_supporting_text').val()) === ''
        ) {
            showError(
                '#sa_document1_supporting_text',
                'Please enter text for Supporting Document 1.'
            );
        }

        if (
            $('#sa_document2')[0].files.length > 0 &&
            $.trim($('#sa_document2_supporting_text').val()) === ''
        ) {
            showError(
                '#sa_document2_supporting_text',
                'Please enter text for Supporting Document 2.'
            );
        }

        // ---- Applicant Personal Information ----
        validateRequired('#id_proof', 'Please select the ID proof document type.');

        // ID proof file: mandatory, PDF/JPG/JPEG, maximum 2 MB.
        validateFile(
            '#id_proof_file',
            true,
            ['pdf', 'jpg', 'jpeg'],
            2 * 1024 * 1024,
            'ID proof file size should not exceed 2 MB.',
            'Only PDF, JPG and JPEG files are allowed.',
            'Please upload your ID proof.'
        );

        // ---- Declaration ----
        if (!$('#declaration').is(':checked')) {
            showError(
                '#declaration',
                'Please accept the declaration before submitting.'
            );
        }

        // Scroll to the first error so the user can see it.
        if (!isValid) {
            const firstError = $('.is-invalid').first();
            if (firstError.length) {
                $('html, body').animate({ scrollTop: firstError.offset().top - 120 }, 200);
            }
            return;
        }

        // Submit only when every frontend validation passes.
        $('#submit_button').prop('disabled', true);
        $('#submit_button').closest('form').trigger('submit');
    });

});

// Wait until the page is fully loaded
document.addEventListener('DOMContentLoaded', function () {

    let tooltip;

    document.querySelectorAll('.cursor-tooltip').forEach(el => {

        el.addEventListener('mouseenter', function () {
            tooltip = document.createElement('div');
            tooltip.className = 'custom-cursor-tooltip';
            tooltip.innerHTML = el.dataset.tooltip;
            document.body.appendChild(tooltip);
        });

        el.addEventListener('mousemove', function (e) {
            if (!tooltip) return;

            const offsetX = 15;
            const offsetY = 15;

            tooltip.style.left = (e.clientX + offsetX) + 'px';
            tooltip.style.top  = (e.clientY + offsetY) + 'px';
            tooltip.style.opacity = 1;

            tooltip.style.setProperty('--arrow-left', '10px');
            tooltip.style.setProperty('--arrow-top', '-6px');
        });

        el.addEventListener('mouseleave', function () {
            if (tooltip) tooltip.remove();
            tooltip = null;
        });

    });
});
</script>
</body>
</html>