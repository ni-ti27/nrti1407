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
            <h4>Second Appeal Form (Online Request)</h4><br>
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

            <form name="sa-online" id="sa-online" method="post" enctype="multipart/form-data" action="{{ route('secondAppealOnlineSave') }}" novalidate>
            @csrf

            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <h5 class="card-header">Public Authority Details:</h5>
                        <div class="card-body">
                            <div class="row justify-content-center">
                                <div class="form-group col-md-4 mb-2">
                                    <label>Department/Public Authority</label>
                                    <select name="applied_dept" class="form-control" id="applied_dept" @readonly(true)>
                                        <option value="{{ $data['deptData']['applied_dept']->dept_code }}">
                                            {{ $data['deptData']['applied_dept']->department }}
                                        </option>
                                    </select>
                                </div>

                                <div class="form-group col-md-4 mb-2">
                                    <label>Sub Department</label>
                                    <select name="applied_subdept" class="form-control" id="applied_subdept" @readonly(true)>
                                        <option value="{{ $data['deptData']['applied_subdept']->office_code }}">
                                            {{ $data['deptData']['applied_subdept']->department }}
                                        </option>
                                    </select>
                                </div>

                                <div class="form-group col-md-4 mb-2">
                                    <label>Sub Office</label>
                                    <select name="applied_office" class="form-control" id="applied_office" @readonly(true)>
                                        <option value="{{ $data['deptData']['applied_office']->suboffice_code }}">
                                            {{ $data['deptData']['applied_office']->department }}
                                        </option>
                                    </select>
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
                                    <label for="name">Applicant Name</label>
                                    <input type="text" class="form-control" name="name" id="name" value="{{ isset($faRequestDetails->name) ? $faRequestDetails->name : '' }}" placeholder="Firstname Lastname" readonly>
                                </div>

                                <div class="form-group col-md-6 mb-2" style="pointer-events: none;">
                                    <label for="gender">Gender</label>
                                    <select class="form-control" name="gender" id="gender" readonly>
                                        <option value="male" {{ isset($faRequestDetails->gender) && $faRequestDetails->gender === 'male' ? 'selected' : '' }}>Male</option>
                                        <option value="female" {{ isset($faRequestDetails->gender) && $faRequestDetails->gender === 'female' ? 'selected' : '' }}>Female</option>
                                        <option value="other" {{ isset($faRequestDetails->gender) && $faRequestDetails->gender === 'other' ? 'selected' : '' }}>Other</option>
                                    </select>
                                </div>
                            </div>

                            <div class="row justify-content-center">
                                <label for="address_line1">Address</label>
                                <div class="form-group col-md-4 mb-2">
                                    <input type="text" class="form-control" name="address_line1" id="address_line1" value="{{ isset($faRequestDetails->address_line1) ? $faRequestDetails->address_line1 : '' }}" placeholder="Address Line 1" readonly>
                                </div>
                                <div class="form-group col-md-4 mb-2">
                                    <input type="text" class="form-control" name="address_line2" id="address_line2" value="{{ isset($faRequestDetails->address_line2) ? $faRequestDetails->address_line2 : '' }}" placeholder="Address Line 2" readonly>
                                </div>
                                <div class="form-group col-md-4 mb-2">
                                    <input type="text" class="form-control" name="address_line3" id="address_line3" value="{{ isset($faRequestDetails->address_line3) ? $faRequestDetails->address_line3 : '' }}" placeholder="Address Line 3" readonly>
                                </div>
                            </div>

                            <div class="row justify-content-center">
                                <div class="form-group col-md-4 mb-2">
                                    <label for="pincode">Pincode</label>
                                    <input type="text" class="form-control" name="pincode" id="pincode" value="{{ isset($faRequestDetails->pincode) ? $faRequestDetails->pincode : '' }}" placeholder="Pin Code" readonly>
                                </div>
                                <div class="form-group col-md-4 mb-2" style="pointer-events: none;">
                                    <label for="country">Country</label>
                                    <select class="form-control @error('country') is-invalid @enderror" name="country" id="country" readonly>
                                        <option value="1">India</option>
                                    </select>
                                </div>
                                <div class="form-group col-md-4 mb-2" style="pointer-events: none;">
                                    <label for="state">State</label>
                                    <select name="state" class="form-control" id="state" readonly>
                                        <option value="{{ $data['stateData']->id }}">{{ $data['stateData']->name }}</option>
                                    </select>
                                </div>
                            </div>

                            <div class="row justify-content-center" style="pointer-events: none;">
                                <div class="form-group col-md-4 mb-2">
                                    <label>District</label>
                                    <select class="form-control @error('district') is-invalid @enderror" name="district" id="district" readonly>
                                        @if($data['district'] == null)
                                            <option value="0">Others</option>
                                        @else
                                            <option value="{{ $data['district']->id }}" selected>{{ $data['district']->name }}</option>
                                        @endif
                                    </select>
                                    @error('district')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                <div class="form-group col-md-4 mb-2">
                                    <label>Taluka</label>
                                    <select class="form-control @error('taluka') is-invalid @enderror" name="taluka" id="taluka" readonly>
                                        @if($data['taluka'] == null)
                                            <option value="0">Others</option>
                                        @else
                                            <option value="{{ $data['taluka']->id }}">{{ $data['taluka']->name }}</option>
                                        @endif
                                    </select>
                                    @error('taluka')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                <div class="form-group col-md-4 mb-2">
                                    <label>Village</label>
                                    <select class="form-control @error('village') is-invalid @enderror" name="village" id="village" readonly>
                                        @if($data['village'] == null)
                                            <option value="0">Others</option>
                                        @else
                                            <option value="{{ $data['village']->id }}">{{ $data['village']->name }}</option>
                                        @endif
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
                                    <label>Phone Number</label>
                                    <input type="text" class="form-control" name="phone_no" id="phone_no" value="{{ isset($faRequestDetails->phone_no) ? $faRequestDetails->phone_no : '' }}" placeholder="0832 2347874" readonly>
                                </div>

                                <div class="form-group mb-2 col-md-4">
                                    <label>Mobile Number</label>
                                    <input type="text" class="form-control" name="mobile_no" id="mobile_no" value="{{ isset($faRequestDetails->mobile_no) ? $faRequestDetails->mobile_no : '' }}" placeholder="+91 9865478864" readonly>
                                </div>

                                <div class="form-group mb-2 col-md-4">
                                    <label>Email Address</label>
                                    <input type="email" class="form-control" name="email_id" id="email_id" value="{{ isset($faRequestDetails->email_id) ? $faRequestDetails->email_id : '' }}" readonly>
                                </div>
                            </div>

                            <div class="row justify-content-center">
                                <div class="form-group col-md-4 mb-2">
                                    <label>Citizenship</label>
                                    <input type="text" readonly class="form-control" name="origin_country" id="origin_country" value="Indian" placeholder="Bharat">
                                </div>

                                <div class="form-group col-md-4 mb-2" style="pointer-events: none;">
                                    <label>Education</label>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="edu_status" id="edu_status1" value="1" {{ isset($data['submitReq']->edu_status) && $data['submitReq']->edu_status == 1 ? 'checked' : '' }}>
                                        <label class="form-check-label" for="edu_status1">Educated</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="edu_status" id="edu_status2" value="0" {{ isset($data['submitReq']->edu_status) && $data['submitReq']->edu_status == 0 ? 'checked' : '' }}>
                                        <label class="form-check-label" for="edu_status2">Non-Educated</label>
                                    </div>
                                </div>

                                <div class="form-group col-md-4 mb-2" style="pointer-events: none;">
                                    <label>Is Applicant Below Poverty Line?</label>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="is_bpl" id="is_not_bpl" value="0" {{ $data['submitReq']->is_bpl == 0 ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_not_bpl">No</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="is_bpl" id="is_bpl" value="1" {{ $data['submitReq']->is_bpl == 1 ? 'checked' : '' }}>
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
                                    <label for="reg_no">RTI Request Registration Number</label>
                                    <input type="text" class="form-control" name="reg_no" id="reg_no" value="{{ isset($data['submitReq']->reg_no) ? $data['submitReq']->reg_no : '' }}" placeholder="Requested Registration Number" readonly>
                                    @error('reg_no')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="form-group col-md-6 mb-2">
                                    <label for="reg_date">RTI Request Filed on (Date)</label>
                                    <input type="text" class="form-control reservationdate" name="reg_date" id="reg_date" value="{{ isset($data['submitReq']->created_at) ? $data['submitReq']->created_at->format('d/m/Y') : '' }}" data-toggle="datetimepicker" disabled>
                                    <input type="hidden" name="hidden_reg_date" id="hidden_reg_date" value="{{ $data['submitReq']->created_at }}">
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
                                    <label for="pio_name">PIO Name</label>
                                    <input type="text" class="form-control" name="pio_name" id="pio_name" value="{{ isset($faRequestDetails->pioname) ? $faRequestDetails->pioname : '' }}" placeholder="PIO Name" readonly>
                                    <input type="hidden" id="pio_id" name="pio_id" value="{{ $faRequestDetails->id }}">
                                </div>
                                <div class="form-group col-md-6 mb-2">
                                    <label for="pio_address">PIO Address</label>
                                    <input type="text" class="form-control reservationdate" name="pio_address" id="pio_address" value="{{ isset($faRequestDetails->pioaddr) ? $faRequestDetails->pioaddr : '' }}" readonly>
                                </div>
                            </div>
                            <br>
                            <div class="row justify-content-center">
                                <div class="form-group col-md-6 mb-2">
                                    <label for="pio_response_reason">Nature of Response of PIO (Ground for Appeal)</label>
                                    <input type="text" class="form-control" name="pio_response_reason" id="pio_response_reason" value="{{ isset($faRequestDetails->pioResponseData['reason']) ? $faRequestDetails->pioResponseData['reason'] : '' }}" readonly>
                                    <input type="hidden" id="pio_response_display" name="pio_response_display" value="{{ $faRequestDetails->pioResponseData['id'] }}">
                                </div>
                                <div class="form-group col-md-6 mb-2">
                                    <label>Copy of the RTI Application (Only Pdf)</label><br>
                                    <a href="{{ asset($data['filePath']) }}" target="_blank">{{ $data['submitReq']->document_name_original }}</a>
                                </div>
                            </div>
                            <br>
                            <div class="row justify-content-center">
                                <div class="form-group col-md-8 mb-2">
                                    <label for="user_text">Requested Text</label>
                                    <textarea class="form-control" name="user_text" id="user_text" style="height: 180px" readonly>{{ isset($data['submitReq']->request_text) ? $data['submitReq']->request_text : '' }}</textarea>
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
                                    <input type="text" class="form-control" name="fa_reg_no" id="fa_reg_no" value="{{ isset($faRequestDetails->fa_reg_no) ? $faRequestDetails->fa_reg_no : '' }}" readonly>
                                </div>
                                <div class="form-group col-md-6 mb-2">
                                    <label for="fa_reg_date">RTI FA Request Filed on (Date)<span class="text-danger">*</span></label>
                                    <input type="text" class="form-control reservationdate" name="fa_reg_date" id="fa_reg_date" value="{{ isset($faRequestDetails->created_at) ? $faRequestDetails->created_at->format('d/m/Y') : '' }}" data-toggle="datetimepicker" disabled>
                                    <input type="hidden" name="hidden_faa_date" id="hidden_faa_date" value="{{ $faRequestDetails->created_at }}">
                                </div>
                            </div>
                            <br>
                            <div class="row justify-content-center">
                                <div class="form-group col-md-6 mb-2">
                                    <label for="faa_name">FAA User Name<span class="text-danger">*</span></label>
                                    <select class="form-control @error('faa_name') is-invalid @enderror" name="faa_name" id="faa_name" readonly>
                                        <option value="{{ isset($requestStatus->name) ? $requestStatus->name : '' }}">{{ $requestStatus->name }}</option>
                                    </select>
                                    <input type="hidden" id="faa_id" name="faa_id" value="{{ $requestStatus->id }}">
                                </div>
                                <div class="form-group col-md-6 mb-2">
                                    <label for="faa_address">FAA User Address<span class="text-danger">*</span></label>
                                    <select class="form-control @error('faa_address') is-invalid @enderror" name="faa_address" id="faa_address" readonly>
                                        <option value="{{ isset($requestStatus->address1) ? $requestStatus->address1 : '' }}">{{ $requestStatus->address1 }}</option>
                                    </select>
                                </div>
                            </div>
                            <br>
                            <div class="row justify-content-center">
                                <div class="form-group col-md-6 mb-2">
                                    <label for="fa_pio_name">PIO Name<span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="fa_pio_name" value="{{ isset($faRequestDetails->pioname) ? $faRequestDetails->pioname : '' }}" placeholder="PIO Name" readonly>
                                </div>
                                <div class="form-group col-md-6 mb-2">
                                    <label for="fa_pio_address">PIO Address<span class="text-danger">*</span></label>
                                    <input type="text" class="form-control reservationdate" id="fa_pio_address" value="{{ isset($faRequestDetails->pioaddr) ? $faRequestDetails->pioaddr : '' }}" readonly>
                                </div>
                            </div>

                            <br>

                            <div class="row justify-content-center">
                                @if(isset($filePaths['First Appeal']))
                                    <div class="form-group col-md-6 mb-2" style="text-align:center">
                                        <label for="fa_application_doc">FAA Document PDF<span class="text-danger">*</span></label>
                                        <br>
                                        <a href="{{ asset($filePaths['First Appeal']) }}" target="_blank">First Appeal Document</a>
                                    </div>
                                @endif

                                @if(!empty($filePaths['Support']))
                                    <div class="form-group col-md-6 mb-2" style="text-align:center">
                                        <label for="fa_support_doc">FAA Support Document PDF<span class="text-danger">*</span></label>
                                        <br>
                                        <a href="{{ asset($filePaths['Support']) }}" target="_blank">First Appeal Support Document</a>
                                    </div>
                                @endif
                            </div>

                            <div class="row justify-content-center">
                                <div class="form-group col-md-8 mb-2">
                                    <label for="faa_requested_text">Requested Text<span class="text-danger">*</span></label>
                                    <textarea class="form-control" name="faa_requested_text" id="faa_requested_text" style="height: 140px" readonly>{{ $faRequestDetails->requested_note }}</textarea>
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
                                    <label for="sa_application_doc">Copy of Reply of FA<span class="text-danger" id="faa_reply_star">*</span></label>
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
                                        <option value="1" {{ old('id_proof') == '1' ? 'selected' : '' }}>Aadhar Card</option>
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

$(document).ready(function () {

    /* ------------------------------------------------------------------
     * Conditional mandatory logic
     * FAA response = "No Response within the Time Limit" (value 2)
     *   -> Copy of Reply of FA becomes optional
     * ------------------------------------------------------------------ */
    function isFaaNoResponse() {
        return $('#faa_resp_dropdown').val() === '2';
    }

    function updateRequiredMarks() {
        var optional = isFaaNoResponse();
        $('#faa_reply_star').toggleClass('d-none', optional);

        // Clear a stale "required" error once the field is no longer mandatory.
        if (optional) {
            $('#sa_application_doc').removeClass('is-invalid').next('.invalid-feedback').remove();
        }
    }

    $('#faa_resp_dropdown').on('change', updateRequiredMarks);
    updateRequiredMarks();

    $('#submit_button').click(function (e) {
        e.preventDefault();

        $('.invalid-feedback').remove();
        $('.form-control').removeClass('is-invalid');

        // Also clear errors on controls that may not have form-control.
        $('#declaration').removeClass('is-invalid');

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

        // 1. Nature of response of FAA: mandatory.
        if ($('#faa_resp_dropdown').val() === '') {
            showError(
                '#faa_resp_dropdown',
                'Please select a response from the dropdown.'
            );
        }

        // 2. Copy of Reply of FA: mandatory unless FAA response is
        //    "No Response within the Time Limit". If a file is still uploaded
        //    in that case, its type and size are still checked (PDF, max 5 MB).
        validateFile(
            '#sa_application_doc',
            !isFaaNoResponse(),
            ['pdf'],
            5 * 1024 * 1024,
            'File size should not exceed 5 MB.',
            'Only PDF files are allowed.',
            'Please upload the copy of the First Appeal reply.'
        );

        // 3. Supporting Document 1: optional, maximum 5 MB.
        validateFile(
            '#sa_document1',
            false,
            ['pdf', 'doc', 'docx', 'txt', 'xls', 'xlsx', 'jpg', 'jpeg'],
            5 * 1024 * 1024,
            'Supporting Document 1 must not exceed 5 MB.',
            'Only PDF, DOC, DOCX, TXT, XLS, XLSX, JPG and JPEG files are allowed.',
            ''
        );

        // 4. Supporting Document 2: optional, maximum 5 MB.
        validateFile(
            '#sa_document2',
            false,
            ['pdf', 'doc', 'docx', 'txt', 'xls', 'xlsx', 'jpg', 'jpeg'],
            5 * 1024 * 1024,
            'Supporting Document 2 must not exceed 5 MB.',
            'Only PDF, DOC, DOCX, TXT, XLS, XLSX, JPG and JPEG files are allowed.',
            ''
        );

        // 5. Supporting text is required only when a document is uploaded.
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

        // 6. ID proof document type: mandatory.
        if ($('#id_proof').val() === '') {
            showError(
                '#id_proof',
                'Please select the ID proof document type.'
            );
        }

        // 7. ID proof file: mandatory, maximum 2 MB.
        validateFile(
            '#id_proof_file',
            true,
            ['pdf', 'jpg', 'jpeg'],
            2 * 1024 * 1024,
            'ID proof file size should not exceed 2 MB.',
            'Only PDF, JPG and JPEG files are allowed.',
            'Please upload your ID proof.'
        );

        // 8. Declaration: mandatory.
        if (!$('#declaration').is(':checked')) {
            showError(
                '#declaration',
                'Please accept the declaration before submitting.'
            );
        }

        // Submit only when every frontend validation passes.
        if (isValid) {
            $('#submit_button').prop('disabled', true);
            $('#submit_button').closest('form').trigger('submit');
        }
    });

});


function checkSubmit()
{
    let declarationCheckBox = document.querySelector('#declaration');
    let submit_button = document.querySelector('#submit_button');

    submit_button.disabled = !declarationCheckBox.checked;
}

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

            // Tooltip position relative to cursor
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