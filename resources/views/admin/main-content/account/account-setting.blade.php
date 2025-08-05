@extends('admin.layouts.master')
@section('title', 'Account')
@section('main-content')

    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="row">
            <div class="col-md-12">
                <div class="nav-align-top">
                    <ul class="nav nav-pills flex-column flex-md-row mb-6 gap-2 gap-lg-0">
                        <li class="nav-item">
                            <a class="nav-link active" href="javascript:void(0);"><i
                                    class="ri-group-line me-1_5"></i>Account</a>
                        </li>
                    </ul>
                </div>
                <div class="card mb-6">
                    <!-- Account -->
                    <div class="card-body">
                        <div class="d-flex align-items-start align-items-sm-center gap-6">
                            <img src="{{ asset('adminAssets/images/avatars') . '/' . Auth::user()->profile_image }}"
                                alt="user-avatar" class="d-block w-px-100 h-px-100 rounded" id="uploadedAvatar" />
                            <div class="button-wrapper">
                                <label for="upload" class="btn btn-sm btn-primary me-3 mb-4" tabindex="0">
                                    <form action="{{ url('admin/account-avatar') }}" method="POST"
                                        enctype="multipart/form-data" id="avatarUploadForm">
                                        @csrf
                                        <span class="d-none d-sm-block">Upload new photo</span>
                                        <i class="ri-upload-2-line d-block d-sm-none"></i>
                                        <input type="file" name="avatar" id="upload" class="account-file-input"
                                            hidden accept="image/png, image/jpeg"
                                            onchange="document.getElementById('avatarUploadForm').submit();" />
                                    </form>
                                </label>
                                <button type="button" class="btn btn-sm btn-outline-danger account-image-reset mb-4">
                                    <i class="ri-refresh-line d-block d-sm-none"></i>
                                    <span class="d-none d-sm-block">Reset</span>
                                </button>

                                <div>Allowed JPG, GIF or PNG. Max size of 2 MB</div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body pt-0">
                        <form id="formAccountSettings" method="POST" ac action="{{ url('admin/account-info') }}">
                            @csrf
                            <div class="row mt-1 g-5">
                                <div class="col-md-6">
                                    <div class="form-floating form-floating-outline">
                                        <input class="form-control" type="text" id="firstName" name="firstName"
                                            value="{{ Auth::user()->first_name }}" autofocus />
                                        <label for="firstName">First Name</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating form-floating-outline">
                                        <input class="form-control" type="text" name="lastName" id="lastName"
                                            value="{{ Auth::user()->last_name }}" />
                                        <label for="lastName">Last Name</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating form-floating-outline">
                                        <input class="form-control" type="text" id="email" name="email"
                                            value="{{ Auth::user()->email }}" placeholder="john.doe@example.com" />
                                        <label for="email">E-mail</label>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="input-group input-group-merge">
                                        <div class="form-floating form-floating-outline">
                                            <input type="number" id="phoneNumber" name="phoneNumber" class="form-control"
                                                value="{{ Auth::user()->phone }}" placeholder="+92312 355 6789" />
                                            <label for="phoneNumber">Phone Number</label>
                                        </div>
                                        {{-- <span class="input-group-text">US (+1)</span> --}}
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating form-floating-outline">
                                        <input type="text" class="form-control" id="address" name="address"
                                            value="{{ Auth::user()->address }}" placeholder="Address" />
                                        <label for="address">Address</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating form-floating-outline">
                                        <input class="form-control" type="text" id="state" name="city"
                                            value="{{ Auth::user()->city }}" placeholder="California" />
                                        <label for="state">City</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating form-floating-outline">
                                        <input type="text" class="form-control" id="zipCode" name="zipCode"
                                            value="{{ Auth::user()->postal_code }}" placeholder="231465"
                                            maxlength="6" />
                                        <label for="zipCode">Zip Code</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating form-floating-outline">
                                        <select id="country" name="country" class="select2 form-select">
                                            <option value="">Select</option>
                                            <option value="Australia"
                                                {{ Auth::user()->country == 'Australia' ? 'selected' : '' }}>Australia
                                            </option>
                                            <option value="Bangladesh"
                                                {{ Auth::user()->country == 'Bangladesh' ? 'selected' : '' }}>Bangladesh
                                            </option>
                                            <option value="Belarus"
                                                {{ Auth::user()->country == 'Belarus' ? 'selected' : '' }}>Belarus</option>
                                            <option value="Brazil"
                                                {{ Auth::user()->country == 'Brazil' ? 'selected' : '' }}>Brazil</option>
                                            <option value="Canada"
                                                {{ Auth::user()->country == 'Canada' ? 'selected' : '' }}>Canada</option>
                                            <option value="China"
                                                {{ Auth::user()->country == 'China' ? 'selected' : '' }}>China</option>
                                            <option value="France"
                                                {{ Auth::user()->country == 'France' ? 'selected' : '' }}>France</option>
                                            <option value="Germany"
                                                {{ Auth::user()->country == 'Germany' ? 'selected' : '' }}>Germany</option>
                                            <option value="India"
                                                {{ Auth::user()->country == 'India' ? 'selected' : '' }}>India</option>
                                            <option value="Indonesia"
                                                {{ Auth::user()->country == 'Indonesia' ? 'selected' : '' }}>Indonesia
                                            </option>
                                            <option value="Pakistan"
                                                {{ Auth::user()->country == 'Pakistan' ? 'selected' : '' }}>Pakistan
                                            </option>
                                            <option value="Italy"
                                                {{ Auth::user()->country == 'Italy' ? 'selected' : '' }}>Italy</option>
                                            <option value="Japan"
                                                {{ Auth::user()->country == 'Japan' ? 'selected' : '' }}>Japan</option>
                                            <option value="Korea"
                                                {{ Auth::user()->country == 'Korea, Republic of' ? 'selected' : '' }}>
                                                Korea, Republic of</option>
                                            <option value="Mexico"
                                                {{ Auth::user()->country == 'Mexico' ? 'selected' : '' }}>Mexico</option>
                                            <option value="Philippines"
                                                {{ Auth::user()->country == 'Philippines' ? 'selected' : '' }}>Philippines
                                            </option>
                                            <option value="Russia"
                                                {{ Auth::user()->country == 'Russian Federation' ? 'selected' : '' }}>
                                                Russian Federation</option>
                                            <option value="South Africa"
                                                {{ Auth::user()->country == 'South Africa' ? 'selected' : '' }}>South
                                                Africa</option>
                                            <option value="Thailand"
                                                {{ Auth::user()->country == 'Thailand' ? 'selected' : '' }}>Thailand
                                            </option>
                                            <option value="Turkey"
                                                {{ Auth::user()->country == 'Turkey' ? 'selected' : '' }}>Turkey</option>
                                            <option value="Ukraine"
                                                {{ Auth::user()->country == 'Ukraine' ? 'selected' : '' }}>Ukraine</option>
                                            <option value="United Arab Emirates"
                                                {{ Auth::user()->country == 'United Arab Emirates' ? 'selected' : '' }}>
                                                United Arab Emirates</option>
                                            <option value="United Kingdom"
                                                {{ Auth::user()->country == 'United Kingdom' ? 'selected' : '' }}>United
                                                Kingdom</option>
                                            <option value="United States"
                                                {{ Auth::user()->country == 'United States' ? 'selected' : '' }}>United
                                                States</option>
                                        </select>
                                        <label for="country">Country</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating form-floating-outline">
                                        <select id="language" name="language" class="select2 form-select">
                                            <option value="">Select Language</option>
                                            <option value="en" {{ Auth::user()->language == 'en' ? 'selected' : '' }}>
                                                English</option>
                                            <option value="ur" {{ Auth::user()->language == 'ur' ? 'selected' : '' }}>
                                                Urdu</option>
                                            <option value="fr" {{ Auth::user()->language == 'fr' ? 'selected' : '' }}>
                                                French</option>
                                            <option value="de" {{ Auth::user()->language == 'de' ? 'selected' : '' }}>
                                                German</option>
                                            <option value="pt" {{ Auth::user()->language == 'pt' ? 'selected' : '' }}>
                                                Portuguese</option>
                                        </select>
                                        <label for="language">Language</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating form-floating-outline">
                                        <select id="timeZones" name="timeZones" class="select2 form-select">
                                            <option value="">Select Timezone</option>
                                            <option value="-12"
                                                {{ Auth::user()->timezone == '-12' ? 'selected' : '' }}>(GMT-12:00)
                                                International Date Line West</option>
                                            <option value="-11"
                                                {{ Auth::user()->timezone == '-11' ? 'selected' : '' }}>(GMT-11:00) Midway
                                                Island, Samoa</option>
                                            <option value="-10"
                                                {{ Auth::user()->timezone == '-10' ? 'selected' : '' }}>(GMT-10:00) Hawaii
                                            </option>
                                            <option value="-9" {{ Auth::user()->timezone == '-9' ? 'selected' : '' }}>
                                                (GMT-09:00) Alaska</option>
                                            <option value="-8" {{ Auth::user()->timezone == '-8' ? 'selected' : '' }}>
                                                (GMT-08:00) Pacific Time (US & Canada)</option>
                                            <option value="-8" {{ Auth::user()->timezone == '-8' ? 'selected' : '' }}>
                                                (GMT-08:00) Tijuana, Baja California</option>
                                            <option value="-7" {{ Auth::user()->timezone == '-7' ? 'selected' : '' }}>
                                                (GMT-07:00) Arizona</option>
                                            <option value="-7" {{ Auth::user()->timezone == '-7' ? 'selected' : '' }}>
                                                (GMT-07:00) Chihuahua, La Paz, Mazatlan</option>
                                            <option value="-7" {{ Auth::user()->timezone == '-7' ? 'selected' : '' }}>
                                                (GMT-07:00) Mountain Time (US & Canada)</option>
                                            <option value="5" {{ Auth::user()->timezone == '5' ? 'selected' : '' }}>
                                                (GMT+05:00) Islamabad, Karachi</option>
                                            <option value="-6" {{ Auth::user()->timezone == '-6' ? 'selected' : '' }}>
                                                (GMT-06:00) Central America</option>
                                            <option value="-6" {{ Auth::user()->timezone == '-6' ? 'selected' : '' }}>
                                                (GMT-06:00) Central Time (US & Canada)</option>
                                            <option value="-6" {{ Auth::user()->timezone == '-6' ? 'selected' : '' }}>
                                                (GMT-06:00) Guadalajara, Mexico City, Monterrey</option>
                                            <option value="-6" {{ Auth::user()->timezone == '-6' ? 'selected' : '' }}>
                                                (GMT-06:00) Saskatchewan</option>
                                            <option value="-5" {{ Auth::user()->timezone == '-5' ? 'selected' : '' }}>
                                                (GMT-05:00) Bogota, Lima, Quito, Rio Branco</option>
                                            <option value="-5" {{ Auth::user()->timezone == '-5' ? 'selected' : '' }}>
                                                (GMT-05:00) Eastern Time (US & Canada)</option>
                                            <option value="-5" {{ Auth::user()->timezone == '-5' ? 'selected' : '' }}>
                                                (GMT-05:00) Indiana (East)</option>
                                            <option value="-4" {{ Auth::user()->timezone == '-4' ? 'selected' : '' }}>
                                                (GMT-04:00) Atlantic Time (Canada)</option>
                                            <option value="-4" {{ Auth::user()->timezone == '-4' ? 'selected' : '' }}>
                                                (GMT-04:00) Caracas, La Paz</option>
                                        </select>
                                        <label for="timeZones">Timezone</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating form-floating-outline">
                                        <select id="currency" name="currency" class="select2 form-select">
                                            <option value="">Select Currency</option>
                                            <option value="usd"
                                                {{ Auth::user()->currency == 'usd' ? 'selected' : '' }}>USD</option>
                                            <option value="euro"
                                                {{ Auth::user()->currency == 'euro' ? 'selected' : '' }}>Euro</option>
                                            <option value="pound"
                                                {{ Auth::user()->currency == 'pound' ? 'selected' : '' }}>Pound</option>
                                            <option value="bitcoin"
                                                {{ Auth::user()->currency == 'bitcoin' ? 'selected' : '' }}>Bitcoin
                                            </option>
                                            <option value="pkr"
                                                {{ Auth::user()->currency == 'pkr' ? 'selected' : '' }}>PKR</option>
                                        </select>
                                        <label for="currency">Currency</label>
                                    </div>
                                </div>
                            </div>
                            <div class="mt-6">
                                <button type="submit" class="btn btn-primary me-3">Save changes</button>
                                <button type="reset" class="btn btn-outline-secondary">Reset</button>
                            </div>
                        </form>
                    </div>
                    <!-- /Account -->
                </div>
                <div class="card mb-6">
                    <h5 class="card-header">Change Password</h5>
                    <div class="card-body">
                        <form id="formAccountSecurity" action="{{ url('admin/account-password-update') }}"
                            method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="currentPassword" class="form-label">Current Password</label>
                                <input type="password" id="currentPassword" class="form-control"
                                    placeholder="••••••••••••" name="currentPassword" />
                            </div>
                            <div class="mb-3">
                                <label for="newPassword" class="form-label">New Password</label>
                                <input type="password" id="newPassword" class="form-control" placeholder="••••••••••••"
                                    name="newPassword" />
                            </div>
                            <div class="mb-3">
                                <label for="confirmPassword" class="form-label">Confirm New Password</label>
                                <input type="password" id="confirmPassword" class="form-control"
                                    placeholder="••••••••••••" name="confirmPassword" />
                            </div>
                            <button type="submit" class="btn btn-primary deactivate-account">Save changes</button>
                        </form>
                    </div>
                </div>
                <div class="card">
                    <h5 class="card-header">Delete Account</h5>
                    <div class="card-body">
                        <form id="formAccountDeactivation" onsubmit="return false">
                            <div class="form-check mb-6 ms-3">
                                <input class="form-check-input" type="checkbox" name="accountActivation"
                                    id="accountActivation" />
                                <label class="form-check-label" for="accountActivation">I confirm my account
                                    deactivation</label>
                            </div>
                            <button type="submit" class="btn btn-danger deactivate-account" disabled="disabled">
                                Deactivate Account
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
