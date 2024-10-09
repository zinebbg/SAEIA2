<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SAE'IA 2024</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap.min.css" integrity="sha512-jnSuA4Ss2PkkikSOLtYs8BlYIeeIK1h99ty4YfvRPAlzr377vr3CXDb7sb7eEEBYjDtcYj+AjBH3FLv5uSJuXg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/2.11.8/umd/popper.min.js" integrity="sha512-TPh2Oxlg1zp+kz3nFA0C5vVC6leG/6mm1z9+mA81MI5eaUVqasPLO8Cuk4gMF4gUfP5etR73rgU/8PNMsSesoQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <link rel="stylesheet" href="{{ asset('css/accueil.css') }}">
</head>
<body>
    <!-- Header -->
    @include('partials.header')

    <div class="img-background">
    <!-- Hero Content -->
    <div class="hero-content">
        <h1>{{ __('messages.hero_title_sub') }}</h1>
    </div>
</div>

<section class="ai-world-section">
    <div class="left-content" style="margin-right: 25px;">
        <table class="table" style="font-size: 11px;">
            <thead>
                <tr>
                    <th scope="col" style="background: transparent; width: 250px;"></th>
                    <th scope="col" style="width: 70px;background-color: rgb(73, 5, 112);color: aliceblue;">{{ __('messages.ai_world_table.header.1') }}</th>
                    <th scope="col" style="width: 70px;background-color: rgb(115, 73, 139);color: aliceblue;">{{ __('messages.ai_world_table.header.2') }}</th>
                    <th scope="col" style="width: 70px;background-color: rgb(213, 192, 228);">{{ __('messages.ai_world_table.header.3') }}</th>
                    <th scope="col" style="width: 70px;">{{ __('messages.ai_world_table.header.4') }}</th>
                </tr>
            </thead>
            <tbody>
            <tr>
                <th scope="row" style="text-align: left;">{{ __('messages.row1') }}</th>
                <td><img src="../assets/check.png" alt="check" style="width: 18px;"></td>
                <td><img src="../assets/check.png" alt="check" style="width: 18px;"></td>
                <td><img src="../assets/check.png" alt="check" style="width: 18px;"></td>
                <td><img src="../assets/check.png" alt="check" style="width: 18px;"></td>
            </tr>
            <tr>
                <th scope="row" style="text-align: left;">{{ __('messages.row2') }}</th>
                <td><img src="../assets/check.png" alt="check" style="width: 18px;"></td>
                <td><img src="../assets/check.png" alt="check" style="width: 18px;"></td>
                <td><img src="../assets/check.png" alt="check" style="width: 18px;"></td>
                <td><img src="../assets/check.png" alt="check" style="width: 18px;"></td>
            </tr>
            <tr>
                <th scope="row" style="text-align: left;">{{ __('messages.row3') }}</th>
                <td><img src="../assets/check.png" alt="check" style="width: 18px;"></td>
                <td><img src="../assets/check.png" alt="check" style="width: 18px;"></td>
                <td><img src="../assets/check.png" alt="check" style="width: 18px;"></td>
                <td><img src="../assets/check.png" alt="check" style="width: 18px;"></td>
            </tr>
            <tr>
                <th scope="row" style="text-align: left;">{{ __('messages.row4') }}</th>
                <td><img src="../assets/check.png" alt="check" style="width: 18px;"></td>
                <td><img src="../assets/check.png" alt="check" style="width: 18px;"></td>
                <td><img src="../assets/check.png" alt="check" style="width: 18px;"></td>
                <td><img src="../assets/check.png" alt="check" style="width: 18px;"></td>
            </tr>
            <tr>
                <th scope="row" style="text-align: left;">{{ __('messages.row5') }}</th>
                <td><img src="../assets/check.png" alt="check" style="width: 18px;"></td>
                <td><img src="../assets/check.png" alt="check" style="width: 18px;"></td>
                <td><img src="../assets/check.png" alt="check" style="width: 18px;"></td>
                <td></td>
            </tr>
            <tr>
                <th scope="row" style="text-align: left;">{{ __('messages.row6') }}</th>
                <td><img src="../assets/check.png" alt="check" style="width: 18px;"></td>
                <td><img src="../assets/check.png" alt="check" style="width: 18px;"></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <th scope="row" style="text-align: left;">{{ __('messages.row7') }}</th>
                <td><img src="../assets/check.png" alt="check" style="width: 18px;"></td>
                <td><img src="../assets/check.png" alt="check" style="width: 18px;"></td>
                <td><img src="../assets/check.png" alt="check" style="width: 18px;"></td>
                <td></td>
            </tr>
            <tr>
                <th scope="row" style="text-align: left;">{{ __('messages.row8') }}</th>
                <td><img src="../assets/check.png" alt="check" style="width: 18px;"></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <th scope="row" style="text-align: left;">{{ __('messages.row9') }}</th>
                <td><img src="../assets/check.png" alt="check" style="width: 18px;"></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <th scope="row" style="text-align: left;">{{ __('messages.row10') }}</th>
                <td style="font-weight: bold;">2000 MAD</td>
                <td style="font-weight: bold;">1200 MAD</td>
                <td style="font-weight: bold;">800 MAD</td>
                <td style="font-weight: bold;">500 MAD</td>
            </tr>
            </tbody>
        </table>
    </div>
    <div class="right-content" style="margin-left: 50px;">
        <h2>{{ __('messages.why_join.title') }}</h2>
        @foreach (__('messages.why_join.content') as $paragraph)
            <p>{{ $paragraph }}</p>
        @endforeach
    </div>
</section>
<section class="ai-world ai-world-section">
    <h2>{{ __('messages.pass_date') }}</h2>
</section>
    <section class="formulaire-section">
        <div class="container">
              <form data-testid="renderer-form" action="../formHandler/inscriptionFormHandler.php" method="POST" enctype="multipart/form-data">
                <h2 class="text-center">{{ __('messages.form_title') }}  </h2>
                <div data-testid="dynamic-input-wrapper" class="element-form">
                    <div data-testid="dynamic-input-formgroup" id="Nom" >
                        <div><label data-testid="dynamic-input-controllabel" >{{ __('messages.name') }}<i class="text-danger">*</i> </label></div>
                        <input data-testid="Text-Input" name="Nom" aria-label="Nom" type="text" class="form-control" value="<?php echo $_SESSION["ATTENDANCE_DATA"]["familyName"] ?? ""; ?>" required>
                        <i class="text-danger"> <?php echo $_SESSION["ATTENDENCE_ERRORS"]["familyNameerr"] ?? ""; ?></i>
                    </div>
                </div>
                <div data-testid="dynamic-input-wrapper" class="element-form">
                    <div data-testid="dynamic-input-formgroup" id="Prenom" >
                        <div><label data-testid="dynamic-input-controllabel">{{ __('messages.first_name') }}<i class="text-danger">*</i></label></div>
                        <input data-testid="Text-Input" name="Prenom" aria-label="Prenom" type="text" class="form-control" value="<?php echo $_SESSION["ATTENDANCE_DATA"]["firstName"] ?? ""; ?>" required>
                        <i class="text-danger"> <?php echo $_SESSION["ATTENDENCE_ERRORS"]["firstNameerr"] ?? ""; ?></i>
                    </div>
                </div>
                <div data-testid="dynamic-input-wrapper" class="element-form">
                    <div data-testid="dynamic-input-formgroup" id="Company" >
                        <div><label data-testid="dynamic-input-controllabel" >{{ __('messages.organization') }}<i class="text-danger">*</i></label></div>
                        <input data-testid="Text-Input" name="Entreprise" aria-label="Entreprise" type="text" class="form-control" value="<?php echo $_SESSION["ATTENDANCE_DATA"]["entreprise"] ?? ""; ?>" required>
                        <i class="text-danger"> <?php echo $_SESSION["ATTENDENCE_ERRORS"]["entrepriseerr"] ?? ""; ?></i>
                    </div>
                </div>
                <div data-testid="dynamic-input-wrapper" class="element-form">
                    <div data-testid="dynamic-input-formgroup" id="JobTitle" >
                        <div><label data-testid="dynamic-input-controllabel" >{{ __('messages.job_title') }} <i class="text-danger">*</i></label></div>
                        <input data-testid="Text-Input" name="TitreEmploi" maxlength="100" aria-label="TitreEmploi" type="text" class="form-control" value="<?php echo $_SESSION["ATTENDANCE_DATA"]["jobTitle"] ?? ""; ?>" required>
                        <i class="text-danger"> <?php echo $_SESSION["ATTENDENCE_ERRORS"]["jobtitleerr"] ?? ""; ?></i>
                      </div>
                </div>
                <div data-testid="dynamic-input-wrapper" class="element-form">
                    <div data-testid="dynamic-input-formgroup" id="Email" >
                        <div><label data-testid="dynamic-input-controllabel" >{{ __('messages.email') }}<i class="text-danger">*</i></label></div>
                        <input data-testid="Email-Input" name="Email" maxlength="80" aria-label="Email" type="email" class="form-control" value="<?php echo $_SESSION["ATTENDANCE_DATA"]["email"] ?? ""; ?>" required>
                        <i class="text-danger"> <?php echo $_SESSION["ATTENDENCE_ERRORS"]["emailerr"] ?? ""; ?></i>
                    </div>
                </div>
                <div data-testid="dynamic-input-wrapper" class="element-form">
                    <div data-testid="dynamic-input-formgroup" id="Phone">
                        <div><label data-testid="dynamic-input-controllabel" >{{ __('messages.phone') }}</label></div>
                        <div data-testid="Telephone-Input" >
                            <div class="telephone-input-container " >
                              <div class="input-group mb-3" >
                                <select name="country_code" style="width:41%;" class="input-group-text" >
                                  <option id="<?php echo $_SESSION["ATTENDANCE_DATA"]["countryCode"] ?? "212"; ?>" selected > <?php echo $_SESSION["ATTENDANCE_DATA"]["countryCode"] ?? "Morocco (+212)"; ?> </option>
                                    <?php
                                    foreach ( config('countryCodes') as $key => $value ) {
                                        echo "<option id='".$key."'> ".$value."  </option>";
                                    }
                                    ?>
                                  </select>
                                  <input name="Phone" maxlength="9" type="text" class="form-control" value="<?php echo $_SESSION["ATTENDANCE_DATA"]["phone"] ?? ""; ?>">

                              </div>
                              <i class="text-danger"> <?php echo $_SESSION["ATTENDENCE_ERRORS"]["phoneerr"] ?? ""; ?></i>
                          </div>
                        </div>
                    </div>
                </div>

                <div data-testid="dynamic-input-wrapper" class="element-form">
                    <div data-testid="dynamic-input-formgroup" id="Phone">
                        <div><label data-testid="dynamic-input-controllabel" >{{ __('messages.pass_type') }}<i class="text-danger">*</i></label></div>
                        <div data-testid="Pass-Input" >
                            <div class="pass-input-container">
                                <select class="form-control" name="pass_type" value="" required>
                                  <option value="<?php echo $_SESSION["ATTENDANCE_DATA"]["passType"] ?? "1"; ?>" selected><?php echo $_SESSION["ATTENDANCE_DATA"]["passTypeVal"] ?? "Pass Guest"; ?></option>
                                    <option value="2">Pass  Attendee</option>
                                    <option value="3">Pass Premium</option>
                                    <option value="4">Pass VIP</option>
                                  </select>
                            </div>
                        </div>
                    </div>
                </div>

                <div data-testid="dynamic-input-wrapper" class="element-form">
                    <div data-testid="dynamic-input-formgroup" id="virement">
                        <div><label data-testid="dynamic-input-controllabel" >{{ __('messages.transfer_photo') }}<i class="text-danger">*</i> <i class="text-primary">**</i></label></div>

                        <div data-testid="virement-Input" >
                            <div class="virement-input-container"><input name="virement_inscription"  type="file" class="form-control" required></div>
                            <i class="text-danger"> <?php echo $_SESSION["ATTENDENCE_ERRORS"]["virementerr"] ?? ""; ?></i>
                            <div><label data-testid="dynamic-input-controllabel" > <i class="text-primary">**veuiller charger une photo de votre reçu bancaire</i> </label></div>
                        </div>
                    </div>
                </div>



             <div class="div-btn">
             <a href="#!"><button class="cta-button grise">{{ __('messages.submit') }}</button></a>
             <!--
                <input data-dtm="submit_form_response" type="submit" value="{{ __('messages.submit') }}" class="btn btn-override btn-primary">
                                -->
            </div>
            <div><label data-testid="dynamic-input-controllabel" > <i class="text-danger">* </i><i>: {{ __('messages.required_fields') }}</i> </label></div>
               </form>
         </div>
    </section>

 <!-- footer -->
    @include('partials.footer')
  <!-- end of footer-->

    <script src="{{ asset('js/script.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/js/bootstrap.min.js" integrity="sha512-ykZ1QQr0Jy/4ZkvKuqWn4iF3lqPZyij9iRv6sGqLRdTPkY69YX6+7wvVGmsdBbiIfN/8OdsI7HABjvEok6ZopQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

</body>
</html>

