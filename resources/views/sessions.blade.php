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
    <!-- Video Background with Hero Content -->
    <div class="img-background">
        <!-- Hero Content -->
        <div class="hero-content">
            <h1>{{ __('messages.sessions_head') }}</h1>
        </div>
    </div>


    <section class="intervenants-section">
    <div class="container">
        <div class="row">
        <div class="column card">
                <p>{{ __('messages.panel_ia_attractiveness') }}</p>
                <br/>
                <div>
                    <button type="button" class="btn btn-danger btn-override" style="font-size: 14px;" data-bs-toggle="modal" data-bs-target="#pdfModal_Territorial_Attractiveness">{{ __('messages.learn_more') }}</button>
                </div>
                <div class="modal fade" id="pdfModal_Territorial_Attractiveness" tabindex="-1" aria-labelledby="pdfModalLabel_Territorial_Attractiveness" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="pdfModalLabel_Territorial_Attractiveness">{!! __('messages.panel_ia_attractiveness') !!}</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <iframe src="{{ asset('assets/sessions_pdf/Panel_A_AI_and_Territorial_Attractiveness_Panel.pdf') }}" width="100%" height="500px"></iframe>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="column card">
                <p>{{ __('messages.panel_gouvernance') }}</p>
                <br/>
                <div>
                    <button type="button" class="btn btn-danger btn-override" style="font-size: 14px;" data-bs-toggle="modal" data-bs-target="#pdfModal_gouvernance">{{ __('messages.learn_more') }}</button>
                </div>
                <div class="modal fade" id="pdfModal_gouvernance" tabindex="-1" aria-labelledby="pdfModalLabel_gouvernance" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="pdfModalLabel_gouvernance">{!! __('messages.panel_gouvernance') !!}</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <iframe src="{{ asset('assets/sessions_pdf/Panel_B_Gouvernance_Resonsable_de_IA.pdf') }}" width="100%" height="500px"></iframe>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="column card">
                <p>{{ __('messages.workshops_companies') }}</p>
                <br/>
                <div>
                    <button type="button" class="btn btn-danger btn-override" style="font-size: 14px;" data-bs-toggle="modal" data-bs-target="#pdfModal_workshops_companies">{{ __('messages.learn_more') }}</button>
                </div>
                <div class="modal fade" id="pdfModal_workshops_companies" tabindex="-1" aria-labelledby="pdfModalLabel_workshops_companies" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="pdfModalLabel_workshops_companies">{!! __('messages.workshops_companies') !!}</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <iframe src="{{ asset('assets/sessions_pdf/Panel_D_entrepreunariat_IA.pdf') }}" width="100%" height="500px"></iframe>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="column card">
                <p>{{ __('messages.institution_ia') }}</p>
                <div>
                    <button type="button" class="btn btn-danger btn-override" style="font-size: 14px;" data-bs-toggle="modal" data-bs-target="#pdfModal_institution_ia">{{ __('messages.learn_more') }}</button>
                </div>
                <div class="modal fade" id="pdfModal_institution_ia" tabindex="-1" aria-labelledby="pdfModalLabel_institution_ia" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="pdfModalLabel_institution_ia">{!! __('messages.institution_ia') !!}</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <iframe src="{{ asset('assets/sessions_pdf/Panel_G_Role_des_ONG.pdf') }}" width="100%" height="500px"></iframe>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>            
        </div>
        <div class="row">

<div class="column card">
        <p>{{ __('messages.conferences_prestige') }}</p>
        <div>
        <button type="button" class="btn btn-danger btn-override" style="font-size: 14px;" data-bs-toggle="modal" data-bs-target="#pdfModal_prestige">{{ __('messages.learn_more') }}</button>
        </div>      
        <div class="modal fade" id="pdfModal_prestige" tabindex="-1" aria-labelledby="pdfModalLabel_prestige" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="pdfModalLabel_prestige">{{ __('messages.conferences_prestige') }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <iframe src="{{ asset('assets/sessions_pdf/Prestige_Conf.pdf') }}" width="100%" height="500px"></iframe>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
        
    </div>
            <div class="column card">
                <p>{!! __('messages.AI_prompt') !!}</p>
                <div>
                    <button type="button" class="btn btn-danger btn-override" style="font-size: 14px;" data-bs-toggle="modal" data-bs-target="#pdfModal_AI_prompt">{{ __('messages.learn_more') }}</button>
                </div>

                <div class="modal fade" id="pdfModal_AI_prompt" tabindex="-1" aria-labelledby="pdfModalLabel_AI_prompt" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="pdfModalLabel_AI_prompt">{!! __('messages.AI_prompt') !!}</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <iframe src="{{ asset('assets/sessions_pdf/AI_prompt.pdf') }}" width="100%" height="500px"></iframe>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    <div class="column card">
        <p>{{ __('messages.panel_flying_lab') }}</p>
        <div>
            <button type="button" class="btn btn-danger btn-override" style="font-size: 14px;" data-bs-toggle="modal" data-bs-target="#pdfModal_flying_lab">{{ __('messages.learn_more') }}</button>
        </div>

        <div class="modal fade" id="pdfModal_flying_lab" tabindex="-1" aria-labelledby="pdfModalLabel_flying_lab" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="pdfModalLabel_flying_lab">{{ __('messages.panel_flying_lab') }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <iframe src="{{ asset('assets/sessions_pdf/Panel_C_Flying_Labs.pdf') }}" width="100%" height="500px"></iframe>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
    
    </div>
    <div class="column card">
        <p>{{ __('messages.session_posters') }}</p>
        <a href="/poster"><button class="btn btn-danger btn-override" style="font-size: 14px;">{{ __('messages.learn_more') }}</button></a>
    </div>
</div>
       
        <div class="row">
            <div class="column card">
                <p>{!! __('messages.debate_AFD_ethique') !!}</p>
                <div>
                <button type="button" class="btn btn-danger btn-override" style="font-size: 14px;" data-bs-toggle="modal" data-bs-target="#pdfModal_debate_AFD_ethique">{{ __('messages.learn_more') }}</button>
                </div>      
                <div class="modal fade" id="pdfModal_debate_AFD_ethique" tabindex="-1" aria-labelledby="pdfModalLabel_debate_AFD_ethique" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="pdfModalLabel_debate_AFD_ethique">{{ __('messages.debate_AFD_ethique') }}</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <iframe src="{{ asset('assets/sessions_pdf/PANEL_E_Advancing_Euro-Med_intercultural_cooperation_on_AI_ethics.pdf') }}" width="100%" height="500px"></iframe>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div>
                </div>
                <p>{!! __('messages.debate_anna_lindh') !!}</p>
            </div>
            <div class="column card">
                <p>{!! __('messages.debate_AFD_prejuge') !!}</p>
                <div>
                <button type="button" class="btn btn-danger btn-override" style="font-size: 14px;" data-bs-toggle="modal" data-bs-target="#pdfModal_debate_AFD_prejuge">{{ __('messages.learn_more') }}</button>
                </div>      
                <div class="modal fade" id="pdfModal_debate_AFD_prejuge" tabindex="-1" aria-labelledby="pdfModalLabel_debate_AFD_prejuge" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="pdfModalLabel_debate_AFD_prejuge">{{ __('messages.debate_AFD_prejuge') }}</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <iframe src="{{ asset('assets/sessions_pdf/PANEL_F_Addressing_bias_in_Euro-Med_AI_development.pdf') }}" width="100%" height="500px"></iframe>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div>
                </div>
                <p>{!! __('messages.debate_anna_lindh') !!}</p>
            </div>
            <div class="column card">
                <p>{!! __('messages.debate_AFD_base') !!}</p>
                <div>
                <button type="button" class="btn btn-danger btn-override" style="font-size: 14px;" data-bs-toggle="modal" data-bs-target="#pdfModal_debate_AFD_base">{{ __('messages.learn_more') }}</button>
                </div>      
                <div class="modal fade" id="pdfModal_debate_AFD_base" tabindex="-1" aria-labelledby="pdfModalLabel_debate_AFD_base" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="pdfModalLabel_debate_AFD_base">{{ __('messages.debate_AFD_base') }}</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <iframe src="{{ asset('assets/sessions_pdf/PANEL_H_Establishing_an_inclusive_Euro-Med_foundation_for_AI_access.pdf') }}" width="100%" height="500px"></iframe>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div>
                </div>
                <p>{!! __('messages.debate_anna_lindh') !!}</p>
            </div>
            <div class="column card">
                <p>{!! __('messages.debate_AFD_pratique') !!}</p>
                <div>
                <button type="button" class="btn btn-danger btn-override" style="font-size: 14px;" data-bs-toggle="modal" data-bs-target="#pdfModal_debate_AFD_pratique">{{ __('messages.learn_more') }}</button>
                </div>      
                <div class="modal fade" id="pdfModal_debate_AFD_pratique" tabindex="-1" aria-labelledby="pdfModalLabel_debate_AFD_pratique" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="pdfModalLabel_debate_AFD_pratique">{{ __('messages.debate_AFD_pratique') }}</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <iframe src="{{ asset('assets/sessions_pdf/PANEL_I_Implementing_inclusive_AI_practices_for_Euro-Med_Social_Good.pdf') }}" width="100%" height="500px"></iframe>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div>
                </div>
                <p>{!! __('messages.debate_anna_lindh') !!}</p>
            </div>
        </div>
        <div class="row">
       
       <div class="column card">
               <p>{!! __('messages.panel_afriq_ai') !!}</p>

               <div>
                   <button type="button" class="btn btn-danger btn-override" style="font-size: 14px;" data-bs-toggle="modal" data-bs-target="#pdfModal_afriq_ai">{{ __('messages.learn_more') }}</button>
               </div>

               
               <div class="modal fade" id="pdfModal_afriq_ai" tabindex="-1" aria-labelledby="pdfModalLabel_afriq_ai" aria-hidden="true">
                   <div class="modal-dialog modal-dialog-centered modal-lg">
                       <div class="modal-content">
                           <div class="modal-header">
                               <h5 class="modal-title" id="pdfModalLabel_afriq_ai">{!! __('messages.panel_afriq_ai') !!}</h5>
                               <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                           </div>
                           <div class="modal-body">
                               <iframe src="{{ asset('assets/sessions_pdf/Table_Ronde_1_Afriq_AI_WSD.pdf') }}" width="100%" height="500px"></iframe>
                           </div>
                           <div class="modal-footer">
                               <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                           </div>
                       </div>
                   </div>
               </div>
               
           </div>
           <div class="column card">
               <p>{!! __('messages.panel_universities') !!}</p>
               <div>
                   <button type="button" class="btn btn-danger btn-override" style="font-size: 14px;" data-bs-toggle="modal" data-bs-target="#pdfModal_universities">{{ __('messages.learn_more') }}</button>
               </div>
               <div class="modal fade" id="pdfModal_universities" tabindex="-1" aria-labelledby="pdfModalLabel_universities" aria-hidden="true">
                   <div class="modal-dialog modal-dialog-centered modal-lg">
                       <div class="modal-content">
                           <div class="modal-header">
                               <h5 class="modal-title" id="pdfModalLabel_universities">{!! __('messages.panel_universities') !!}</h5>
                               <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                           </div>
                           <div class="modal-body">
                               <iframe src="{{ asset('assets/sessions_pdf/Table_Ronde_2_IA_Universites.pdf') }}" width="100%" height="500px"></iframe>
                           </div>
                           <div class="modal-footer">
                               <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                           </div>
                       </div>
                   </div>
               </div>
           </div>
     
           <div class="column card">
               <p>{!! __('messages.dialogue_med_eb') !!}</p>
               <div>
                   <button type="button" class="btn btn-danger btn-override" style="font-size: 14px;" data-bs-toggle="modal" data-bs-target="#pdfModal_dialogue_med_eb">{{ __('messages.learn_more') }}</button>
               </div>
               <div class="modal fade" id="pdfModal_dialogue_med_eb" tabindex="-1" aria-labelledby="pdfModalLabel_dialogue_med_eb" aria-hidden="true">
                   <div class="modal-dialog modal-dialog-centered modal-lg">
                       <div class="modal-content">
                           <div class="modal-header">
                               <h5 class="modal-title" id="pdfModalLabel_dialogue_med_eb">{!! __('messages.dialogue_med_eb') !!}</h5>
                               <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                           </div>
                           <div class="modal-body">
                               <iframe src="{{ asset('assets/sessions_pdf/Table_Ronde_3_Dialogue_MED-EB.pdf') }}" width="100%" height="500px"></iframe>
                           </div>
                           <div class="modal-footer">
                               <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                           </div>
                       </div>
                   </div>
               </div>
           </div>

           <div class="column card">
               <p>{!! __('messages.panel_ai_for_all') !!}</p>
               <div>
                   <button type="button" class="btn btn-danger btn-override" style="font-size: 14px;" data-bs-toggle="modal" data-bs-target="#pdfModal_ai_for_all">{{ __('messages.learn_more') }}</button>
               </div>
               <div class="modal fade" id="pdfModal_ai_for_all" tabindex="-1" aria-labelledby="pdfModalLabel_ai_for_all" aria-hidden="true">
                   <div class="modal-dialog modal-dialog-centered modal-lg">
                       <div class="modal-content">
                           <div class="modal-header">
                               <h5 class="modal-title" id="pdfModalLabel_ai_for_all">{!! __('messages.panel_ai_for_all') !!}</h5>
                               <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                           </div>
                           <div class="modal-body">
                               <iframe src="{{ asset('assets/sessions_pdf/Table_Ronde_4_IA_et_perspectives_futures.pdf') }}" width="100%" height="500px"></iframe>
                           </div>
                           <div class="modal-footer">
                               <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                           </div>
                       </div>
                   </div>
               </div>
           </div> 
           <div class="column card">
               <p>{!! __('messages.AI_Corner') !!}</p>
               <div>
                   <button type="button" class="btn btn-danger btn-override" style="font-size: 14px;" data-bs-toggle="modal" data-bs-target="#pdfModal_AI_Corner">{{ __('messages.learn_more') }}</button>
               </div>

               <div class="modal fade" id="pdfModal_AI_Corner" tabindex="-1" aria-labelledby="pdfModalLabel_AI_Corner" aria-hidden="true">
                   <div class="modal-dialog modal-dialog-centered modal-lg">
                       <div class="modal-content">
                           <div class="modal-header">
                               <h5 class="modal-title" id="pdfModalLabel_AI_Corner">{!! __('messages.AI_Corner') !!}</h5>
                               <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                           </div>
                           <div class="modal-body">
                               <iframe src="{{ asset('assets/sessions_pdf/AI_Corner.pdf') }}" width="100%" height="500px"></iframe>
                           </div>
                           <div class="modal-footer">
                               <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                           </div>
                       </div>
                   </div>
               </div>
           </div>
       </div>
      

        </div>
    </div>
</section>

 <!-- footer -->
    @include('partials.footer')
  <!-- end of footer-->

    <script src="{{ asset('js/script.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/js/bootstrap.min.js" integrity="sha512-ykZ1QQr0Jy/4ZkvKuqWn4iF3lqPZyij9iRv6sGqLRdTPkY69YX6+7wvVGmsdBbiIfN/8OdsI7HABjvEok6ZopQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

</body>
</html>

