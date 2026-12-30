﻿﻿<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Dashboard') }}</title>
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito:400,500,600,700" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/js/select2.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    <script src="{{ asset('js/aqa-subjects.js') }}"></script>
    @include('layouts.adminDashboard.style')
<style>



.lec-page{max-width:980px;margin:0 auto;padding:24px 16px 48px;font-family:'Nunito',sans-serif;color:#1e2a3a}


.lec-header{disâ€play:flex;align-items:center;gap:14px;padding:18px 24px;background:var(--lec-brand,#F87A14);border-radius:10px 10px 0 0;color:#fff}
.lec-header-logo{font-size:28px}
.lec-header h1{margin:0;font-size:clamp(18px,2.5vw,24px);font-weight:800;letter-spacing:-.3px}
.lec-header p{margin:4px 0 0;font-size:12px;opacity:.85}


.lec-stepper{display:flex;align-items:center;padding:0 24px;background:#fff;border-left:1px solid #e4e4ee;border-right:1px solid #e4e4ee;border-bottom:1px solid #e4e4ee}
.lec-step{display:flex;align-items:center;gap:10px;padding:14px 0;flex:1;position:relative;cursor:default}
.lec-step:not(:last-child)::after{content:'';position:absolute;right:0;top:50%;transform:translateY(-50%);width:1px;height:60%;background:#e0e0ea}
.lec-step-num{width:28px;height:28px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:800;flex-shrink:0;background:#e9e9f4;color:#8888a0;border:2px solid #d4d4e4;transition:all .3s}
.lec-step-label{font-size:12px;font-weight:700;câ€olor:#9898b0;line-height:1.3;transition:color .3s}
.lec-step.active .lec-step-num{background:var(--lec-brand,#F87A14);color:#fff;border-color:var(--lec-brand,#F87A14);box-shadow:0 0 0 3px color-mix(in srgb,var(--lec-brand,#F87A14) 20%,transparent)}
.lec-step.active .lec-step-label{color:var(--lec-brand,#F87A14);font-weight:800}
.lec-step.done .lec-step-num{background:#22c55e;color:#fff;border-color:#22c55e}
.lec-step.done .lec-step-label{color:#22c55e}

/*  Step panels  */
.lec-panel{display:none;background:#fff;border:1px solid #e4e4ee;border-top:0;border-radius:0 0 10px 10px;padding:28px 24px}
.lec-panel.active{display:block}

/*  Section headings inside panels  */
.lec-section-title{display:flex;align-items:center;gap:10px;margin:0 0 20px;padding-bottom:12px;border-bottom:2px solid #f0f0f8}
.lec-section-title i{font-size:18px;color:var(--lec-brand,#F87A14)}
.lec-section-title h2{margin:0;font-size:17px;font-weight:800;color:#1e2a3a}
.lec-section-title p{margin:3px 0 0;font-size:12px;color:#8090a0}

/*  Form fields  */
.lec-form-row{display:grid;gap:18px;margin-bottom:18px}
.lec-form-row.cols-2{grid-template-columns:1fr 1fr}
.lec-form-row.cols-3{grid-template-columns:1fr 1fr 1fr}
.lec-form-row.cols-1{grid-template-columns:1fr}
.lec-field-group{}
.lec-label{display:flex;align-items:center;gap:7px;margin-bottom:7px;font-size:12px;font-weight:700;color:#3a4a5a;text-transform:uppercase;letter-spacing:.3px}
.lec-label i{color:var(--lec-brand,#F87A14);font-size:13px}
.lec-input,.lec-select,.lec-textarea{width:100%;padding:11px 13px;border:1px solid #d0d8e4;border-radius:6px;background:#fafbfc;color:#1e2a3a;font:inherit;font-size:14px;transition:border-color .2s,box-shadow .2s}
.lec-input:focus,.lec-select:focus,.lec-textarea:focus{outline:none;border-color:var(--lec-brand,#F87A14);box-shadow:0 0 0 3px color-mix(in srgb,var(--lec-brand,#F87A14) 12%,transparent);background:#fff}
.lec-textarea{min-height:90px;resize:vertical}
.lec-input[readonly]{background:#f0f4f8;color:#607080;cursor:default}

/*  Radio/checkbox groups  */
.lec-radio-group{display:flex;flex-wrap:wrap;gap:8px}
.lec-radio-pill{display:flex;align-items:center;gap:7px;padding:9px 14px;border:1px solid #d0d8e4;border-radius:20px;cursor:pointer;font-size:13px;color:#3a4a5a;background:#fafbfc;transition:all .2s;user-select:none}
.lec-radio-pill:has(input:checked){border-color:var(--lec-brand,#F87A14);background:color-mix(in srgb,var(--lec-brand,#F87A14) 8%,white);color:var(--lec-brand,#F87A14);font-weight:700}
.lec-radio-pill input{accent-color:var(--lec-brand,#F87A14);width:14px;height:14px}
.lec-checkbox-row{display:flex;align-items:center;gap:10px;cursor:pointer;font-size:14px;color:#1e2a3a}
.lec-checkbox-row input[type=checkbox]{width:17px;height:17px;accent-color:var(--lec-brand,#F87A14);cursor:pointer}

/*  Collapsible sub-fields  */
.lec-sub-field{display:none;margin-top:12px;padding:14px;border-left:3px solid var(--lec-brand,#F87A14);border-radius:0 6px 6px 0;background:#fafbff}

/*  Exam booking widget (inherits existing lec-booking CSS)  */
.lec-booking{--lec-primary:var(--lec-brand,#F87A14);--lec-primary-dark:color-mix(in srgb,var(--lec-primary) 82%,black);--lec-tint:color-mix(in srgb,var(--lec-primary) 8%,white);--lec-border:color-mix(in srgb,var(--lec-primary) 22%,white);margin:0 0 8px;color:#303044;font-family:inherit}
.lec-booking-hero{padding:18px 20px;color:#fff;border-radius:6px 6px 0 0;background:var(--lec-primary);border-bottom:3px solid var(--lec-primary-dark)}
.lec-booking-hero h2{margin:0 0 4px;font-size:clamp(16px,2vw,20px);font-weight:700;color:#fff}
.lec-booking-hero p{margin:0;color:rgba(255,255,255,.88);font-size:12px}
.lec-booking-grid{display:grid;grid-template-columns:minmax(0,1.7fr) minmax(260px,.9fr);gap:14px;padding:14px;background:#fff;border:1px solid #e6e6ec;border-top:0;border-radius:0 0 6px 6px;align-items:start}
.lec-select-panel,.lec-basket-panel{min-width:0;background:#fff;border:1px solid #e3e3e9;border-radius:7px;box-shadow:0 2px 8px rgba(35,35,60,.05);overflow:hidden}
.lec-panel-heading{display:flex;align-items:center;justify-content:space-between;gap:12px;padding:12px 15px;background:#fafafd;border-bottom:1px solid #e8e8ef}
.lec-panel-heading h3{margin:0;color:#303044;font-size:15px;font-weight:700}
.lec-panel-heading .lec-icon{color:var(--lec-primary);font-size:16px;margin-right:7px}
.lec-select-body{padding:14px}
.lec-field-label{display:block;margin:0 0 5px;color:#45455a;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.35px}
.lec-field{width:100%;min-height:40px;padding:8px 10px;border:1px solid #d4d4df;border-radius:5px;background:#fff;color:#343448;font:inherit;font-size:13px}
.lec-field:focus{outline:none;border-color:var(--lec-primary);box-shadow:0 0 0 2px color-mix(in srgb,var(--lec-primary) 15%,transparent)}
.lec-field:disabled{background:#f6f6f8;color:#9292a0;cursor:not-allowed}
.lec-field-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:10px}
.lec-current-subject{margin-top:12px;padding:13px;border:1px solid var(--lec-border);border-left:3px solid var(--lec-primary);border-radius:5px;background:var(--lec-tint)}
.lec-current-top{display:flex;justify-content:space-between;align-items:center;gap:10px}
.lec-current-title{font-size:14px;font-weight:700;color:#303044}
.lec-current-price{font-size:19px;font-weight:800;color:var(--lec-primary);white-space:nowrap}
.lec-current-meta{margin-top:3px;font-size:11px;color:#707080}
.lec-option-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:10px;margin-top:12px}
.lec-entry-panel{margin-top:14px;padding:13px;border:1px solid #e5e5ec;border-radius:7px;background:#fff}
.lec-entry-title{margin:0 0 9px;font-size:12px;font-weight:800;letter-spacing:.5px;color:#303044}
.lec-entry-cards{display:grid;gap:8px}
.lec-entry-card{display:flex;gap:10px;align-items:flex-start;padding:11px;border:1px solid #dedee6;border-radius:6px;background:#fff;cursor:pointer}
.lec-entry-card:has(input:checked){border-color:var(--lec-primary);background:var(--lec-tint);box-shadow:inset 0 0 0 1px var(--lec-primary)}
.lec-entry-card input{margin-top:3px;accent-color:var(--lec-primary)}
.lec-entry-copy{display:block;flex:1;min-width:0}
.lec-entry-head{display:flex;justify-content:space-between;gap:10px;font-size:13px;font-weight:800;color:#303044}
.lec-entry-price{color:var(--lec-primary);white-space:nowrap}
.lec-entry-desc{display:block;margin-top:3px;font-size:11px;line-height:1.4;color:#777787}
.lec-mock-panel{margin-top:12px;padding:10px;border:1px solid #e5e5ec;border-radius:6px;background:#fafafd}
.lec-mock-panel label{display:flex;align-items:center;gap:8px;font-size:12px;cursor:pointer}
.lec-mock-panel input{accent-color:var(--lec-primary);width:15px;height:15px}
.lec-mock-fee{margin-left:auto;color:var(--lec-primary);font-weight:800}
.lec-option-block{min-width:0}
.lec-option-title{margin:0 0 7px;color:#3c3c50;font-size:12px;font-weight:700}
.lec-choice{display:flex;align-items:flex-start;gap:8px;padding:8px 9px;margin:5px 0;min-height:36px;border:1px solid #dedee6;border-radius:5px;cursor:pointer;background:#fff;color:#4b4b5c;font-size:12px}
.lec-choice:has(input:checked){border-color:var(--lec-primary);background:var(--lec-tint);color:var(--lec-primary-dark);box-shadow:inset 0 0 0 1px var(--lec-primary)}
.lec-choice input{margin-top:2px;accent-color:var(--lec-primary)}
/*  Disabled block (AQA tier/NEA not applicable)  */
.lec-block-disabled{opacity:.38;pointer-events:none;user-select:none;transition:opacity .25s}
.lec-block-disabled .lec-option-title{color:#a0a0b0}
.lec-block-disabled .lec-choice{background:#f4f4f7;border-color:#e0e0e8;color:#a0a0b0;cursor:not-allowed}
.lec-block-disabled .lec-choice:has(input:checked){border-color:#c8c8d4;background:#ececf2;box-shadow:none;color:#a0a0b0}
.lec-info{margin-top:10px;padding:9px 10px;border-radius:5px;background:var(--lec-tint);color:#55556a;font-size:11px;line-height:1.5}
.lec-info i{color:var(--lec-primary);margin-right:4px}
.lec-add-row{display:flex;align-items:center;justify-content:flex-end;gap:12px;margin-top:12px;padding-top:11px;border-top:1px solid #e1e1e8}
.lec-add-row strong{color:var(--lec-primary);font-size:19px}
.lec-add-btn,.lec-continue-btn{border:0;border-radius:5px;padding:10px 16px;color:#fff;background:var(--lec-primary);font-weight:700;font-size:12px;cursor:pointer;transition:background .2s,transform .15s}
.lec-add-btn:hover,.lec-continue-btn:hover{background:var(--lec-primary-dark);transform:translateY(-1px)}
.lec-basket-count{padding:4px 8px;border-radius:4px;background:var(--lec-tint);color:var(--lec-primary);font-size:11px;font-weight:700;white-space:nowrap}
.lec-basket-body{padding:10px 12px 13px}
.lec-basket-empty{padding:22px 10px;text-align:center;color:#777787;font-size:12px}
.lec-basket-empty i{display:block;margin-bottom:8px;font-size:22px;color:var(--lec-primary)}
.lec-basket-item{position:relative;padding:10px 32px 10px 7px;border-bottom:1px solid #ededf1}
.lec-basket-item:last-child{border-bottom:0}
.lec-basket-item h4{margin:0 0 2px;color:#38384b;font-size:12px;font-weight:700}
.lec-basket-item .lec-item-meta{color:#777787;font-size:11px}
.lec-basket-item .lec-item-options{display:flex;flex-wrap:wrap;gap:5px;margin-top:6px}
.lec-item-pill{padding:3px 6px;border-radius:4px;background:#f0f0f4;color:#555568;font-size:10px;font-weight:600}
.lec-item-price{float:right;margin-left:7px;color:var(--lec-primary);font-size:12px;font-weight:800}
.lec-remove-item{position:absolute;top:9px;right:1px;border:0;background:transparent;color:#777787;font-size:13px;cursor:pointer}
.lec-remove-item:hover{color:#c0392b}
.lec-basket-total{display:flex;align-items:flex-start;justify-content:space-between;gap:8px;margin:8px 0 10px;padding:10px;border-radius:5px;background:var(--lec-tint);color:#38384b;font-weight:700;flex-wrap:wrap}
.lec-basket-total strong{font-size:16px;color:var(--lec-primary);word-break:break-word;text-align:right;flex-shrink:1}
.lec-basket-note{margin:0 0 10px;color:#777787;font-size:10px;line-height:1.5}
.lec-continue-btn{display:block;width:100%;padding:11px 14px}

/*  Navigation buttons  */
.lec-nav-row{display:flex;align-items:center;justify-content:space-between;margin-top:28px;padding-top:20px;border-top:1px solid #eceef4}
.lec-btn{display:inline-flex;align-items:center;gap:8px;padding:12px 22px;border:0;border-radius:7px;font:700 13px/1 inherit;cursor:pointer;transition:background .2s,transform .15s}
.lec-btn-primary{background:var(--lec-brand,#F87A14);color:#fff}
.lec-btn-primary:hover{background:color-mix(in srgb,var(--lec-brand,#F87A14) 82%,black);transform:translateY(-1px)}
.lec-btn-secondary{background:#f0f4f8;color:#3a4a5a;border:1px solid #d0d8e4}
.lec-btn-secondary:hover{background:#e4eaf2}
.lec-btn-success{background:#16a34a;color:#fff}
.lec-btn-success:hover{background:#15803d;transform:translateY(-1px)}

/*  File upload tiles  */
.lec-upload-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:14px;margin-bottom:16px}
.lec-upload-tile{border:2px dashed #d0d8e4;border-radius:8px;padding:18px 14px;text-align:center;background:#fafbfc;cursor:pointer;transition:border-color .2s,background .2s}
.lec-upload-tile:hover{border-color:var(--lec-brand,#F87A14);background:color-mix(in srgb,var(--lec-brand,#F87A14) 5%,white)}
.lec-upload-tile i{font-size:26px;color:var(--lec-brand,#F87A14);margin-bottom:8px;display:block}
.lec-upload-tile .lec-upload-label{font-size:12px;font-weight:700;color:#3a4a5a;display:block;margin-bottom:4px}
.lec-upload-tile .lec-upload-hint{font-size:10px;color:#8090a0}
.lec-upload-tile input[type=file]{display:none}

/*  Document checklist row  */
.lec-doc-row{display:flex;align-items:center;gap:10px;padding:10px 12px;border:1px solid #d0d8e4;border-radius:6px;background:#fafbfc;margin-bottom:8px}
.lec-doc-row i{font-size:16px;color:var(--lec-brand,#F87A14)}
.lec-doc-row-label{flex:1;font-size:13px;font-weight:600;color:#1e2a3a}
.lec-doc-row input[type=file]{font-size:12px}

/*  Basket summary in Review step  */
.lec-review-basket{background:#fafbff;border:1px solid #e0e4f0;border-radius:8px;padding:16px;margin-bottom:20px}
.lec-review-basket h3{margin:0 0 12px;font-size:15px;font-weight:800;color:#1e2a3a}
.lec-review-item{display:flex;align-items:flex-start;justify-content:space-between;gap:12px;padding:10px 0;border-bottom:1px solid #e8eaf4}
.lec-review-item:last-child{border-bottom:0}
.lec-review-item-name{font-size:13px;font-weight:700;color:#1e2a3a}
.lec-review-item-meta{font-size:11px;color:#8090a0;margin-top:2px}
.lec-review-item-price{font-size:14px;font-weight:800;color:var(--lec-brand,#F87A14);white-space:nowrap}

/*  Registration summary blocks  */
.lec-review-block{background:#fff;border:1px solid #e0e4f0;border-radius:8px;padding:16px;margin:14px 0 0}
.lec-review-block-head{display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:12px}
.lec-review-block-head h3{margin:0;font-size:15px;font-weight:800;color:#1e2a3a;display:flex;align-items:center;gap:8px}
.lec-review-block-head h3 i{font-size:14px;color:var(--lec-brand,#F87A14)}
.lec-edit-btn{display:inline-flex;align-items:center;gap:6px;padding:7px 14px;border:1px solid var(--lec-brand,#F87A14);border-radius:6px;background:color-mix(in srgb,var(--lec-brand,#F87A14) 8%,white);color:var(--lec-brand,#F87A14);font:700 12px/1 inherit;cursor:pointer;transition:background .2s}
.lec-edit-btn:hover{background:color-mix(in srgb,var(--lec-brand,#F87A14) 18%,white)}
.lec-review-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(210px,1fr));gap:10px 18px}
.lec-review-field{padding:8px 10px;border:1px solid #edf0f6;border-radius:6px;background:#fafbff}
.lec-review-field-label{font-size:10px;font-weight:800;text-transform:uppercase;letter-spacing:.4px;color:#8090a0;margin-bottom:3px}
.lec-review-field-value{font-size:13px;font-weight:600;color:#1e2a3a;word-break:break-word}
.lec-review-total{display:flex;align-items:center;justify-content:space-between;gap:10px;margin-top:12px;padding:12px 14px;border-radius:8px;background:color-mix(in srgb,var(--lec-brand,#F87A14) 8%,white);font-weight:700;color:#1e2a3a}
.lec-review-total strong{font-size:19px;color:var(--lec-brand,#F87A14);white-space:nowrap}
@media(max-width:600px){.lec-review-block-head{flex-direction:column;align-items:flex-start;gap:8px}}

/*  Terms block  */
.lec-terms-block{padding:16px;border:1px solid #d0d8e4;border-radius:8px;background:#fafbfc;margin-bottom:20px}

/*  Signature canvas  */
.lec-sig-wrap{border:2px solid #d0d8e4;border-radius:8px;overflow:hidden;background:#fafbfc}
.lec-sig-wrap canvas{display:block;width:100%;height:160px;cursor:crosshair}
.lec-sig-wrap.disabled canvas{cursor:not-allowed;opacity:.5}
.lec-sig-hint{font-size:11px;color:#8090a0;margin-top:6px;text-align:center}

/*  Info/note blocks  */
.lec-note{padding:11px 14px;border-radius:6px;border-left:3px solid;font-size:12px;line-height:1.6;margin-bottom:14px}
.lec-note-info{background:#eff6ff;border-color:#3b82f6;color:#1e40af}
.lec-note-warn{background:#fffbeb;border-color:#f59e0b;color:#92400e}

/*  Responsive  */
@media(max-width:760px){
  .lec-form-row.cols-3,.lec-form-row.cols-2{grid-template-columns:1fr}
  .lec-booking-grid{grid-template-columns:1fr}
  .lec-field-grid{grid-template-columns:repeat(2,minmax(0,1fr))}
  .lec-option-grid{grid-template-columns:1fr}
  .lec-upload-grid{grid-template-columns:1fr}
  .lec-nav-row{flex-direction:column;gap:10px}
  .lec-btn{width:100%;justify-content:center}
}
@media(max-width:480px){
  .lec-field-grid{grid-template-columns:1fr}
  .lec-current-top{flex-direction:column;align-items:flex-start;gap:4px}
  .lec-add-row{flex-direction:column;align-items:stretch}
  .lec-add-row strong{text-align:right}
  .lec-add-btn{width:100%}
}
</style>
</head>

{{--═══════════
     PAGE WRAPPER + FLASH MESSAGES
═══════════════ --}}
<div class="lec-page" id="lecPageRoot">

    @if(session('success'))
    <script>
        document.addEventListener("DOMContentLoaded",function(){
            Swal.fire({icon:'success',title:'Success',text:'{{ session('success') }}',confirmButtonColor:'#57afbfd6'});
        });
    </script>
    @endif
    @if(session('error'))
    <script>
        document.addEventListener("DOMContentLoaded",function(){
            Swal.fire({icon:'error',title:'Error',text:'{{ session('error') }}',confirmButtonColor:'#57afbfd6'});
        });
    </script>
    @endif

    {{--  Brand header  --}}
    <div class="lec-header mainHeadning" style="--lec-brand:#F87A14;">
        <div class="lec-header-logo"><i class="fas fa-graduation-cap"></i></div>
        <div>
            <h1>London Exam Centre</h1>
            <p>Examination Registration &mdash; <span style="opacity:.8;font-size:11px;">All fields marked * are required</span></p>
        </div>
    </div>

    {{--  Step progress bar  --}}
    <div class="lec-stepper">
        <div class="lec-step active" id="stepBar1">
            <div class="lec-step-num">1</div>
            <div class="lec-step-label">Select Services</div>
        </div>
        <div class="lec-step" id="stepBar2">
            <div class="lec-step-num">2</div>
            <div class="lec-step-label">Candidate Details</div>
        </div>
        <div class="lec-step" id="stepBar3">
            <div class="lec-step-num">3</div>
            <div class="lec-step-label">Review &amp; Documents</div>
        </div>
    </div>

    {{--  Saved draft resume banner (Save and resume registration facility)  --}}
    <div id="lecDraftBanner" style="display:none;margin:16px 0 0;padding:14px 18px;background:#e8f7ee;border:1px solid #b7e4c7;border-radius:10px;align-items:center;gap:14px;flex-wrap:wrap;font-size:13px;color:#1e4d2b;">
        <i class="fas fa-clock-rotate-left" style="font-size:18px;color:#16a34a;"></i>
        <div style="flex:1;min-width:200px;">
            <strong>Resume your registration?</strong> You have a saved draft from <span id="lecDraftDate">earlier</span> on this device.
            <span style="display:block;font-size:11px;color:#5a7a66;margin-top:3px;">Photo, ID and other documents are not saved &mdash; you will need to attach them again.</span>
        </div>
        <button type="button" id="lecResumeDraftBtn" class="lec-btn lec-btn-success" style="padding:9px 18px;">
            <i class="fas fa-play"></i> Resume registration
        </button>
        <button type="button" id="lecDiscardDraftBtn" class="lec-btn lec-btn-secondary" style="padding:9px 18px;">
            <i class="fas fa-trash"></i> Start fresh
        </button>
    </div>

    {{--
         FORM (single form, all 3 steps)
    --}}
    <form method="POST" action="{{ url('submit-student') }}" enctype="multipart/form-data" id="examForm">
        @csrf
        <input type="hidden" name="current_domain" id="current_domain">

        {{-- 
             STEP 1  Select Services
         --}}
        <div class="lec-panel active" id="step1">

            {{-- Session --}}
            <div class="lec-section-title">
                <i class="fas fa-calendar-alt sessionFAS"></i>
                <div>
                    <h2>Exam Session</h2>
                    <p>Select the session you want to register for</p>
                </div>
            </div>
            <div class="lec-form-row cols-1" style="margin-bottom:24px;">
                <div class="lec-field-group">
                    <label class="lec-label"><i class="fas fa-calendar-check sessionFAS"></i> Session *</label>
                    <select class="lec-select" id="session" name="session" required>
                        <option value="" disabled>Select Session</option>
                        @foreach ($sessions as $session)
                            <option value="{{ $session->session_name }}"
                                {{ $session->session_name === 'Summer 2027' ? 'selected' : '' }}>
                                {{ $session->session_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- Exam Basket Widget --}}
            <div class="lec-section-title">
                <i class="fas fa-book-open sessionFAS"></i>
                <div>
                    <h2>Find &amp; Book Your Exams</h2>
                    <p>Search by qualification, board or subject code. Add multiple subjects to your basket.</p>
                </div>
            </div>

            <section class="lec-booking" aria-label="Exam selection and basket">
                <div class="lec-booking-hero">
                    <h2><i class="fas fa-graduation-cap" style="margin-right:9px;"></i>Choose your subjects</h2>
                    <p>Select exam board &rarr; qualification &rarr; subject. Option codes and Paper 2 appear automatically where required.</p>
                </div>
                <div class="lec-booking-grid">
                    <div class="lec-select-panel">
                        <div class="lec-panel-heading">
                            <h3><i class="fas fa-search lec-icon"></i>Choose your exam</h3>
                        </div>
                        <div class="lec-select-body">
                            <div class="lec-field-grid">
                                <div>
                                    <label class="lec-field-label" for="lecBoard">Exam board</label>
                                    <select id="lecBoard" class="lec-field" disabled>
                                        <option value="">Select board</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="lec-field-label" for="lecQualification">Qualification</label>
                                    <select id="lecQualification" class="lec-field" disabled>
                                        <option value="">Select qualification</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="lec-field-label" for="lecSubject">Subject</label>
                                    <select id="lecSubject" class="lec-field" disabled>
                                        <option value="">Select subject</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="lec-field-label" for="lecSubjectCode">Subject Code</label>
                                    <input type="text" id="lecSubjectCode" class="lec-field" readonly placeholder="" style="background:#f6f6f8;color:#5a5a6e;cursor:default;">
                                </div>
                                <div>
                                    <label class="lec-field-label" for="lecOptionCode">Option Code</label>
                                    <select id="lecOptionCode" class="lec-field" disabled>
                                        <option value="">Select option code</option>
                                    </select>
                                </div>
                                <div id="lecHistoryPaper2Wrapper" style="display:none;">
                                    <label class="lec-field-label" for="lecHistoryPaper2">Paper 2 Option</label>
                                    <select id="lecHistoryPaper2" class="lec-field">
                                        <option value="" disabled selected>Select Paper 2</option>
                                    </select>
                                </div>
                            </div>
                            <div class="lec-current-subject">
                                <div class="lec-current-top">
                                    <div>
                                        <div class="lec-current-title" id="lecSelectedTitle">Select a subject to view details</div>
                                        <div class="lec-current-meta" id="lecSelectedMeta">Qualification, board and subject code will appear here</div>
                                    </div>
                                    <div class="lec-current-price" id="lecSelectedPrice"></div>
                                </div>
                                <div class="lec-entry-panel" id="lecEntryPanel" style="display:none;">
                                    <p class="lec-entry-title">ENTRY TYPE</p>
                                    <div class="lec-entry-cards">
                                        <label class="lec-entry-card" data-entry-card="written">
                                            <input type="radio" name="lecEntryType" value="written" checked>
                                            <span class="lec-entry-copy"><span class="lec-entry-head"><span>Written examination</span><span class="lec-entry-price" id="lecWrittenPrice"></span></span><span class="lec-entry-desc">Written papers with applicable NEA options.</span></span>
                                        </label>
                                        <label class="lec-entry-card" data-entry-card="written_practical" style="display:none;">
                                            <input type="radio" name="lecEntryType" value="written_practical">
                                            <span class="lec-entry-copy"><span class="lec-entry-head"><span>Written examination + Practical Endorsement</span><span class="lec-entry-price" id="lecWrittenPracticalPrice"></span></span><span class="lec-entry-desc">Complete examination and practical endorsement.</span></span>
                                        </label>
                                        <label class="lec-entry-card" data-entry-card="practical_only" style="display:none;">
                                            <input type="radio" name="lecEntryType" value="practical_only">
                                            <span class="lec-entry-copy"><span class="lec-entry-head"><span>Practical Endorsement only</span><span class="lec-entry-price" id="lecPracticalOnlyPrice"></span></span><span class="lec-entry-desc">Practical sessions only  no written examination.</span></span>
                                        </label>
                                    </div>
                                </div>
                                <div class="lec-option-grid">
                                    <div class="lec-option-block" id="lecTierBlock" style="display:none;">
                                        <p class="lec-option-title"><i class="fas fa-layer-group"></i> Tier</p>
                                        <label class="lec-choice"><input type="radio" name="lecTier" value="Higher Tier"> Higher tier</label>
                                        <label class="lec-choice"><input type="radio" name="lecTier" value="Foundation Tier"> Foundation tier</label>
                                    </div>
                                    <div class="lec-option-block" id="lecNeaBlock" style="display:none;">
                                        <p class="lec-option-title" id="lecNeaTitle"><i class="fas fa-file-alt"></i> NEA (Non-Exam Assessment)</p>
                                        <label class="lec-choice" id="lecNeaNA"><input type="radio" name="lecNea" value="N/A" checked> No new practical endorsement requested</label>
                                        <label class="lec-choice" id="lecNeaCarryForward"><input type="radio" name="lecNea" value="Carry Forward"> Carry forward existing endorsement</label>
                                        <label class="lec-choice" id="lecNeaFrobel" style="display:none;"><input type="radio" name="lecNea" value="Frobel's NEA"> <span>Frobel's NEA support</span></label>
                                        <label class="lec-choice" id="lecNeaBuyPractical" style="display:none;"><input type="radio" name="lecNea" value="Buy Practical"> <span>Buy Practical Endorsement</span></label>
                                    </div>
                                </div>
                                <div class="lec-mock-panel" id="lecMockPanel" style="display:none;">
                                    <label><input type="checkbox" id="lecMockExam" name="lecMockExam" value="1"><span><strong>Add mock exam</strong></span><span class="lec-mock-fee" id="lecMockFee"></span></label>
                                </div>
                                <div class="lec-info" id="lecOptionInfo">Select an entry type to see the applicable options.</div>
                                <div class="lec-add-row">
                                    <strong id="lecAddPrice"></strong>
                                    <button type="button" class="lec-add-btn" id="lecAddToBasket"><i class="fas fa-shopping-cart" style="margin-right:7px;"></i>Add to basket</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <aside class="lec-basket-panel">
                        <div class="lec-panel-heading">
                            <h3><i class="fas fa-shopping-cart lec-icon"></i>Your exam basket</h3>
                            <span class="lec-basket-count" id="lecBasketCount">0 subjects</span>
                        </div>
                        <div class="lec-basket-body">
                            {{-- Live selection preview (shown before Add to basket) --}}
                            <div id="lecSelectionPreview" style="display:none;
                                margin-bottom:8px;padding:10px;
                                background:#fff8f0;border:1px solid #fce0c0;border-radius:7px;
                                font-size:12px;color:#374766;">
                            </div>
                            <div id="lecBasketItems">
                                <div class="lec-basket-empty"><i class="fas fa-shopping-basket"></i>Your basket is empty.<br>Choose an exam and select Add to basket.</div>
                            </div>
                            <div class="lec-basket-total">
                                <span id="lecBasketTotalLabel">Total (0 subjects)</span>
                                <strong id="lecBasketTotal">£0.00</strong>
                            </div>
                            <p class="lec-basket-note">Prices are from the exam-centre fee records. Unconfigured fees are marked as TBC before payment.</p>
                            <!-- <button type="button" class="lec-continue-btn" id="lecContinueRegistration">Continue to registration <i class="fas fa-arrow-right" style="margin-left:7px;"></i></button> -->
                        </div>
                    </aside>
                </div>
                <div id="lecBasketInputs" style="display:none;"></div>
                <input type="hidden" id="predictedGradesFlatInput" name="predicted_grades_flat" value="0">
            </section>

            {{--  Predicted Grades & UCAS Reference  once-per-candidate flat fee  --}}
            <div id="predictedGradesFlatCard" style="
                background: linear-gradient(135deg, #e8f4fd 0%, #ddeeff 100%);
                border: 2px solid #1976D2;
                border-radius: 12px;
                padding: 20px 24px;
                margin: 18px 0 6px;
                display: flex;
                align-items: flex-start;
                gap: 18px;
                box-shadow: 0 2px 10px rgba(25,118,210,0.10);
            ">
                <div style="flex-shrink:0;margin-top:2px;">
                    <span style="
                        display:inline-flex;align-items:center;justify-content:center;
                        width:46px;height:46px;border-radius:50%;
                        background:#1976D2;color:#fff;font-size:21px;
                    "><i class="fas fa-graduation-cap"></i></span>
                </div>
                <div style="flex:1;">
                    <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;margin-bottom:6px;">
                        <strong style="font-size:16px;color:#0d47a1;">Predicted Grades &amp; UCAS Reference</strong>
                        <span style="
                            background:#1976D2;color:#fff;font-size:11px;font-weight:700;
                            padding:2px 10px;border-radius:20px;letter-spacing:.4px;
                        ">ONE-TIME FEE</span>
                    </div>
                    <p style="margin:0 0 12px;font-size:13px;color:#374766;line-height:1.5;">
                        We provide a predicted grade letter and UCAS reference for all your registered subjects.
                        This is a <strong>single flat fee per candidate</strong>  not charged per subject.
                    </p>
                    <div style="display:flex;align-items:center;gap:14px;flex-wrap:wrap;">
                        <div style="display:flex;gap:8px;">
                            <label style="
                                display:flex;align-items:center;gap:7px;cursor:pointer;
                                background:#fff;border:2px solid #1976D2;border-radius:8px;
                                padding:8px 16px;font-size:14px;font-weight:600;color:#0d47a1;
                                transition:background .15s;
                            " id="predFlatYesLabel">
                                <input type="radio" name="predictedGradesFlatChoice" id="predFlatYes" value="yes"
                                    style="accent-color:#1976D2;width:16px;height:16px;">
                                Yes, I need this
                            </label>
                            <label style="
                                display:flex;align-items:center;gap:7px;cursor:pointer;
                                background:#fff;border:2px solid #b0bec5;border-radius:8px;
                                padding:8px 16px;font-size:14px;font-weight:600;color:#546e7a;
                                transition:background .15s;
                            " id="predFlatNoLabel">
                                <input type="radio" name="predictedGradesFlatChoice" id="predFlatNo" value="no" checked
                                    style="accent-color:#90a4ae;width:16px;height:16px;">
                                No, skip this
                            </label>
                        </div>
                        <div id="predFlatFeeDisplay" style="display:none;
                            background:#1976D2;color:#fff;font-size:15px;font-weight:700;
                            padding:8px 18px;border-radius:8px;letter-spacing:.3px;
                        ">
                            + <span id="predFlatFeeAmount">£150.00</span>
                        </div>
                    </div>
                </div>
            </div>
            {{-- /predicted grades flat card --}}

            <div class="lec-nav-row">
                <button type="button" class="lec-btn lec-btn-secondary lec-save-draft" title="Save your progress on this device and finish later">
                    <i class="fas fa-floppy-disk"></i> Save &amp; Resume Later
                </button>
                <button type="button" class="lec-btn lec-btn-primary" id="nextToStep2">
                    Continue to your details <i class="fas fa-arrow-right"></i>
                </button>
            </div>
        </div>{{-- /step1 --}}

        {{-- 
             STEP 2  Candidate Details
         --}}
        <div class="lec-panel" id="step2" style="display:none;">
            <div id="candidate-details" style="scroll-margin-top:20px;"></div>

            {{-- Personal Info --}}
            <div class="lec-section-title">
                <i class="fas fa-user sessionFAS"></i>
                <div>
                    <h2>Personal Information</h2>
                    <p>Use the name exactly as shown on your photo identification</p>
                </div>
            </div>
            <div class="lec-form-row cols-3">
                <div class="lec-field-group">
                    <label class="lec-label"><i class="fas fa-user sessionFAS"></i> First Name *</label>
                    <input type="text" class="lec-input" id="firstName" name="firstName" placeholder="Enter first name" required>
                </div>
                <div class="lec-field-group">
                    <label class="lec-label"><i class="fas fa-user sessionFAS"></i> Surname *</label>
                    <input type="text" class="lec-input" id="surname" name="surname" placeholder="Enter surname" required>
                </div>
                <div class="lec-field-group">
                    <label class="lec-label"><i class="fas fa-birthday-cake sessionFAS"></i> Date of Birth *</label>
                    <input type="date" class="lec-input" id="dob" name="dob" required>
                </div>
            </div>
            <div class="lec-form-row cols-1">
                <div class="lec-field-group">
                    <label class="lec-label"><i class="fas fa-venus-mars sessionFAS"></i> Gender *</label>
                    <select class="lec-select" id="gender" name="gender" required>
                        <option value="" disabled selected>Select gender</option>
                        <option value="male">Male</option>
                        <option value="female">Female</option>
                    </select>
                </div>
            </div>

            {{-- Contact --}}
            <div class="lec-section-title" style="margin-top:24px;">
                <i class="fas fa-address-book sessionFAS"></i>
                <div>
                    <h2>Contact Information</h2>
                    <p>We'll use these details to confirm your registration</p>
                </div>
            </div>
            <div class="lec-form-row cols-2">
                <div class="lec-field-group">
                    <label class="lec-label"><i class="fas fa-envelope sessionFAS"></i> Email Address *</label>
                    <input type="email" class="lec-input" id="email" name="email" placeholder="your@email.com" required>
                    <span id="emailError" style="display:none;color:#e74c3c;font-size:11px;margin-top:4px;"></span>
                </div>
                <div class="lec-field-group">
                    <label class="lec-label"><i class="fas fa-phone sessionFAS"></i> Contact Number *</label>
                    <input type="tel" class="lec-input" id="contactNumber" name="contactNumber" placeholder="+44 7700 000000">
                </div>
            </div>
            <div class="lec-form-row cols-1">
                <div class="lec-field-group">
                    <label class="lec-label"><i class="fas fa-phone-alt sessionFAS"></i> Emergency Contact</label>
                    <input type="tel" class="lec-input" name="emergencyContact" placeholder="Emergency contact number">
                </div>
            </div>

            {{-- Address --}}
            <div class="lec-section-title" style="margin-top:24px;">
                <i class="fas fa-home sessionFAS"></i>
                <div>
                    <h2>Address</h2>
                    <p>UK address for correspondence</p>
                </div>
            </div>
            <div class="lec-form-row cols-1">
                <div class="lec-field-group">
                    <label class="lec-label"><i class="fas fa-mail-bulk sessionFAS"></i> Postcode</label>
                    <div style="display:flex;gap:8px;align-items:center;">
                        <input type="text" class="lec-input" id="postcode" name="postcode" placeholder="e.g. E15 4FF" oninput="postcodeChanged()" style="flex:1;">
                        <button type="button" class="lec-btn lec-btn-secondary" onclick="lookupAddress()" style="white-space:nowrap;padding:10px 14px;font-size:12px;">
                            <i class="fas fa-search-location"></i> Find address
                        </button>
                    </div>
                    <select class="lec-select" id="addressSelect" style="display:none;margin-top:8px;" onchange="selectAddress()">
                        <option value="">Select your address…</option>
                    </select>
                    <small id="addressStatus" style="display:block;font-size:11px;color:#8090a0;margin-top:5px;"></small>
                </div>
            </div>
            <div class="lec-form-row cols-2">
                <div class="lec-field-group">
                    <label class="lec-label"><i class="fas fa-city sessionFAS"></i> Town / City</label>
                    <input type="text" class="lec-input" id="addressLine2" name="addressLine2" placeholder="Town or city">
                </div>
                <div class="lec-field-group">
                    <label class="lec-label"><i class="fas fa-map-marker-alt sessionFAS"></i> Address Line 1</label>
                    <input type="text" class="lec-input" id="addressLine1" name="addressLine1" placeholder="House number and street">
                </div>
            </div>

            {{-- ULN --}}
            <div class="lec-form-row cols-1">
                <div class="lec-field-group">
                    <label class="lec-label"><i class="fas fa-hashtag sessionFAS"></i> ULN  Unique Learner Number (if known)</label>
                    <input type="text" class="lec-input" name="uln" placeholder="10-digit Unique Learner Number">
                </div>
            </div>

            {{-- Previously taken UK exams --}}
            <div class="lec-section-title" style="margin-top:24px;">
                <i class="fas fa-history sessionFAS"></i>
                <div>
                    <h2>Previous UK Exams &amp; Access Arrangements</h2>
                </div>
            </div>

            {{-- Previously taken UK exams? (shows UCI only when Yes) --}}
            <div class="lec-form-row cols-1">
                <div class="lec-field-group">
                    <label class="lec-label"><i class="fas fa-history sessionFAS"></i> Previously taken UK exams?</label>
                    <select class="lec-select" id="prevUkExams" name="previously_taken_uk_exams" onchange="toggleUciBox()">
                        <option value="no" selected>No</option>
                        <option value="yes">Yes</option>
                        <option value="unsure">Not sure</option>
                    </select>
                    <div class="lec-sub-field" id="uciBox" style="display:none;">
                        <label class="lec-label"><i class="fas fa-id-card sessionFAS"></i> UCI (if known)</label>
                        <input type="text" class="lec-input" id="uciNumber" name="uciNumber" placeholder="e.g. 1234567890" maxlength="13">
                    </div>
                </div>
            </div>

            {{-- Access Arrangements --}}
            <div class="lec-form-row cols-1">
                <div class="lec-field-group">
                    <label class="lec-label"><i class="fas fa-universal-access sessionFAS"></i> Do you need access arrangements?</label>
                    <select class="lec-select" id="accessArrangement" name="accessArrangement" onchange="toggleExplanation()">
                        <option value="" disabled selected>Select an option</option>
                        <option value="no">No</option>
                        <option value="yes">Yes</option>
                        <option value="not_sure">Not sure</option>
                    </select>
                    <div class="lec-sub-field" id="explanationArea">
                        <p style="margin:0 0 10px;font-size:12px;color:#55556a;"><i class="fas fa-info-circle" style="color:#3b82f6;margin-right:5px;"></i>Select all that apply. Relevant supporting evidence will be requested in the next step.</p>
                        <div class="lec-radio-group" style="flex-wrap:wrap;gap:7px;">
                            <label class="lec-radio-pill" style="border-radius:6px;font-size:12px;">
                                <input type="checkbox" name="access_arrangement_types[]" value="25_extra_time"> 25% extra time
                            </label>
                            <label class="lec-radio-pill" style="border-radius:6px;font-size:12px;">
                                <input type="checkbox" name="access_arrangement_types[]" value="more_than_25_extra_time"> More than 25% extra time
                            </label>
                            <label class="lec-radio-pill" style="border-radius:6px;font-size:12px;">
                                <input type="checkbox" name="access_arrangement_types[]" value="supervised_rest_breaks"> Supervised rest breaks
                            </label>
                            <label class="lec-radio-pill" style="border-radius:6px;font-size:12px;">
                                <input type="checkbox" name="access_arrangement_types[]" value="alternative_rooming"> Alternative rooming
                            </label>
                        </div>
                        <p style="margin:6px 0 0;font-size:11px;color:#8090a0;">Subject to centre assessment and approval.</p>
                    </div>
                </div>
            </div>

            {{-- Medical / Safeguarding --}}
            <div class="lec-form-row cols-1">
                <div class="lec-field-group">
                    <label class="lec-label"><i class="fas fa-heartbeat sessionFAS"></i> Relevant medical or safeguarding information?</label>
                    <select class="lec-select" id="medicalSelect" name="medicalSelect" onchange="document.getElementById('medicalArea').style.display=this.value==='yes'?'block':'none'">
                        <option value="" disabled selected>Select an option</option>
                        <option value="no">No</option>
                        <option value="yes">Yes</option>
                    </select>
                    <div class="lec-sub-field" id="medicalArea">
                        <textarea class="lec-textarea" name="medicalCondition" id="medicalCondition" placeholder="Relevant medical or safeguarding information only..."></textarea>
                    </div>
                </div>
            </div>

            <div class="lec-nav-row">
                <div style="display:flex;gap:10px;flex-wrap:wrap;">
                    <button type="button" class="lec-btn lec-btn-secondary" id="backToStep1">
                        <i class="fas fa-arrow-left"></i> Back
                    </button>
                    <button type="button" class="lec-btn lec-btn-secondary lec-save-draft" title="Save your progress on this device and finish later">
                        <i class="fas fa-floppy-disk"></i> Save &amp; Resume Later
                    </button>
                </div>
                <button type="button" class="lec-btn lec-btn-primary" id="nextToStep3">
                    Review &amp; Documents <i class="fas fa-arrow-right"></i>
                </button>
            </div>
        </div>{{-- /step2 --}}

        {{-- 
             STEP 3  Review & Documents
         --}}
        <div class="lec-panel" id="step3" style="display:none;">

            {{-- ═══ Registration Summary (complete, before payment) ═══ --}}
            <div class="lec-section-title" style="margin-bottom:0;">
                <i class="fas fa-clipboard-check sessionFAS"></i>
                <div>
                    <h2>Registration Summary</h2>
                    <p>Check everything below before payment. Use the Edit buttons to make changes.</p>
                </div>
            </div>

            {{-- Candidate details block --}}
            <div class="lec-review-block" id="lecReviewCandidateBlock">
                <div class="lec-review-block-head">
                    <h3><i class="fas fa-user sessionFAS"></i> Candidate Details</h3>
                    <button type="button" class="lec-edit-btn" onclick="window.editCandidateDetails()"><i class="fas fa-pen"></i> Edit</button>
                </div>
                <div class="lec-review-grid" id="lecReviewCandidate">
                    <p style="color:#8090a0;font-size:12px;margin:0;">Complete Step 2 to see your details here.</p>
                </div>
            </div>

            {{-- Basket summary (read-only display) --}}
            <div class="lec-review-block" id="lecReviewBookingBlock">
                <div class="lec-review-block-head">
                    <h3><i class="fas fa-shopping-cart sessionFAS"></i> Your Booking</h3>
                    <button type="button" class="lec-edit-btn" onclick="window.editBooking()"><i class="fas fa-pen"></i> Edit</button>
                </div>
                <div class="lec-review-basket" id="lecReviewBasket" style="margin-bottom:0;">
                    <p style="color:#8090a0;font-size:13px;text-align:center;margin:0;">No subjects added yet.</p>
                </div>
                {{-- lecReviewTotal kept as hidden sync target for rebuildBasketTotal --}}
                <span id="lecReviewTotal" style="display:none;"></span>
            </div>

            {{-- Document checklist --}}
            {{-- Doc 2 §5: "Show photo, ID and additional document requirements with accepted file types and size limits." --}}
            <div class="lec-section-title" style="margin-top:4px;">
                <i class="fas fa-paperclip sessionFAS"></i>
                <div>
                    <h2>Document Checklist</h2>
                    <p>Attach the required documents. Accepted formats: <strong>PDF, JPG, PNG</strong>  max <strong>5 MB</strong> per photo, <strong>10 MB</strong> per document.</p>
                </div>
            </div>

            {{-- Photo --}}
            <div class="lec-doc-row" style="margin-bottom:10px;">
                <i class="fas fa-camera sessionFAS"></i>
                <span class="lec-doc-row-label">Passport-style Photo <span style="color:#e74c3c;font-weight:700;">*</span> <span style="font-weight:400;color:#8090a0;font-size:11px;">required · JPG or PNG · max 5 MB</span></span>
                <input type="file" class="lec-input" style="max-width:280px;" id="photo" name="photo" accept=".jpg,.jpeg,.png" required>
            </div>

            {{-- ID Document --}}
            <div class="lec-doc-row" style="margin-bottom:10px;">
                <i class="fas fa-passport sessionFAS"></i>
                <span class="lec-doc-row-label">ID Document (Passport / BRP / Driving Licence) <span style="color:#e74c3c;font-weight:700;">*</span> <span style="font-weight:400;color:#8090a0;font-size:11px;">required · PDF, JPG or PNG · max 10 MB</span></span>
                <input type="file" class="lec-input" style="max-width:280px;" id="idDocument" name="idDocument" accept=".pdf,.jpg,.jpeg,.png" required>
            </div>

            {{-- Supporting documents for Access Arrangements --}}
            {{-- Hidden by default; shown only when candidate selected "Yes" for access arrangements (Step 2). --}}
            <div class="lec-doc-row" id="supportingDocumentsRow" style="margin-bottom:10px;display:none;">
                <i class="fas fa-file-medical sessionFAS"></i>
                <span class="lec-doc-row-label">Supporting Documents <span style="color:#e74c3c;font-weight:700;">*</span> <span style="font-weight:400;color:#8090a0;font-size:11px;">(required  Access Arrangements selected) · PDF, JPG or PNG · max 10 MB each · multiple files allowed</span></span>
                <input type="file" class="lec-input" style="max-width:280px;" id="supportingDocuments" name="supportingDocuments[]" multiple accept=".pdf,.jpg,.jpeg,.png">
            </div>

            {{-- Result Sheets for Practical Carry-Forward (shown only when a carry-forward subject is in the basket) --}}
            <div class="lec-doc-row" style="margin-bottom:10px;display:none;" id="resultSheetSection">
                <i class="fas fa-file-export sessionFAS"></i>
                <span class="lec-doc-row-label">Previous Result Sheet(s) <span style="font-weight:400;color:#8090a0;font-size:11px;">(optional  Practical Endorsement Carry Forward)</span></span>
                <input type="file" class="lec-input" style="max-width:280px;" id="resultSheets" name="result_sheets[]" multiple accept=".pdf,.jpg,.jpeg,.png">
            </div>
            <div id="resultSheetEmailRow" style="display:none;margin:0 0 14px;">
                <label class="lec-checkbox-row" style="display:flex;align-items:flex-start;gap:9px;">
                    <input type="checkbox" id="resultSheetEmailConfirm" name="result_sheet_email_confirm" value="1" style="margin-top:3px;accent-color:#F87A14;width:15px;height:15px;cursor:pointer;">
                    <span style="font-size:12px;color:#55556a;">I cannot upload my result sheet now  <strong>I will email it to the Exams Team.</strong> My registration will stay pending until the sheet is received.</span>
                </label>
            </div>

            {{-- Additional Documents --}}
            <div style="margin-bottom:20px;">
                <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:8px;">
                    <label class="lec-label" style="margin-bottom:0;"><i class="fas fa-folder-plus sessionFAS"></i> Additional Documents</label>
                    <button id="addDoc" class="lec-btn lec-btn-secondary" type="button" style="padding:7px 14px;font-size:12px;">
                        <i class="fas fa-plus"></i> Add document
                    </button>
                </div>
                <div id="additionalDocsContainer"></div>
            </div>

            {{-- ═══ Payment Method ═══ --}}
            <div class="lec-section-title" style="margin-top:8px;">
                <i class="fas fa-credit-card sessionFAS"></i>
                <div>
                    <h2>Payment Method</h2>
                    <p>Choose how you would like to pay</p>
                </div>
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:18px;" id="paymentMethodGrid">
                {{-- Online --}}
                <label id="payOnlineLabel" style="display:flex;align-items:flex-start;gap:12px;padding:14px 16px;border:2px solid var(--lec-brand,#F87A14);border-radius:8px;cursor:pointer;background:color-mix(in srgb,var(--lec-brand,#F87A14) 6%,white);transition:all .2s;">
                    <input type="radio" name="payment_method_choice" id="payOnline" value="online" checked
                        style="margin-top:3px;accent-color:var(--lec-brand,#F87A14);width:16px;height:16px;cursor:pointer;"
                        onchange="togglePaymentMethod()">
                    <div>
                        <div style="font-weight:800;font-size:14px;color:#1e2a3a;"><i class="fas fa-lock" style="color:var(--lec-brand,#F87A14);margin-right:6px;"></i>Pay online</div>
                        <div style="font-size:11px;color:#8090a0;margin-top:3px;">Card payment via secure Stripe checkout</div>
                    </div>
                </label>
                {{-- Offline --}}
                <label id="payOfflineLabel" style="display:flex;align-items:flex-start;gap:12px;padding:14px 16px;border:2px solid #d0d8e4;border-radius:8px;cursor:pointer;background:#fafbfc;transition:all .2s;">
                    <input type="radio" name="payment_method_choice" id="payOffline" value="offline"
                        style="margin-top:3px;accent-color:#16a34a;width:16px;height:16px;cursor:pointer;"
                        onchange="togglePaymentMethod()">
                    <div>
                        <div style="font-weight:800;font-size:14px;color:#1e2a3a;"><i class="fas fa-university" style="color:#16a34a;margin-right:6px;"></i>Pay offline</div>
                        <div style="font-size:11px;color:#8090a0;margin-top:3px;">Cash / bank transfer  invoice emailed to you</div>
                    </div>
                </label>
            </div>
            <input type="hidden" name="offline_payment" id="offlinePaymentInput" value="0">

            {{-- Bank details panel (shown only when offline selected) --}}
            <div id="offlineBankPanel" style="display:none;padding:16px;border:1px solid #b7e4c7;border-radius:8px;background:#e8f7ee;margin-bottom:18px;">
                <div style="font-weight:800;font-size:14px;color:#14532d;margin-bottom:10px;"><i class="fas fa-university" style="margin-right:7px;"></i>Bank transfer details</div>
                <table style="font-size:13px;color:#1e3a2a;border-collapse:collapse;width:100%;">
                    <tr><td style="padding:4px 0;font-weight:700;width:160px;">Bank</td><td>Barclays Bank</td></tr>
                    <tr><td style="padding:4px 0;font-weight:700;">Account Name</td><td>SAEIN LIMITED</td></tr>
                    <tr><td style="padding:4px 0;font-weight:700;">Account Number</td><td>53047849</td></tr>
                    <tr><td style="padding:4px 0;font-weight:700;">Sort Code</td><td>20-37-21</td></tr>
                </table>
                <p style="margin:10px 0 6px;font-size:12px;color:#14532d;">
                    <i class="fas fa-info-circle" style="margin-right:5px;"></i>
                    An invoice marked <strong style="color:#dc2626;">UNPAID</strong> will be emailed to you and the Exams Team. Once payment is received, the admin will mark it as <strong style="color:#16a34a;">PAID</strong>.
                </p>
                {{-- Optional payment slip upload --}}
                <div style="margin-top:12px;">
                    <label style="font-size:12px;font-weight:700;color:#14532d;display:block;margin-bottom:6px;">
                        <i class="fas fa-upload" style="margin-right:5px;"></i>Upload payment slip <span style="font-weight:400;color:#5a7a66;">(optional  you can also email it later)</span>
                    </label>
                    <input type="file" class="lec-input" id="paymentSlip" name="payment_slip"
                        accept=".pdf,.jpg,.jpeg,.png"
                        style="max-width:320px;font-size:12px;">
                    <div style="font-size:11px;color:#5a7a66;margin-top:4px;">PDF, JPG or PNG · max 10 MB</div>
                </div>
            </div>

            {{-- Review & Documents --}}
            <div class="lec-section-title" style="margin-top:8px;">
                <i class="fas fa-file-contract sessionFAS"></i>
                <div>
                    <h2>Review &amp; Documents</h2>
                    <p>Please confirm and accept our terms before signing</p>
                </div>
            </div>
            <div class="lec-terms-block">
                <label class="lec-checkbox-row">
                    <input type="checkbox" id="confirmDetailsCheckbox" name="details_confirmed" value="1">
                    <span>I confirm the candidate details and selected services are correct.</span>
                </label>
                <label class="lec-checkbox-row" style="margin-top:10px;">
                    <input type="checkbox" id="termsCheckbox" name="terms_accepted" value="1">
                    <span>I acknowledge the centre's
                        <a href="#" onclick="openTermsModal(event)" style="color:var(--lec-brand,#F87A14);font-weight:700;">terms</a>.
                    </span>
                </label>
            </div>

            {{-- Terms Modal --}}
            <div id="termsModal" style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,.75);z-index:1000;overflow-y:auto;backdrop-filter:blur(5px);">
                <div style="zoom:.8;background:#fff;max-width:960px;margin:40px auto;border-radius:16px;box-shadow:0 12px 32px rgba(0,0,0,.25);padding:32px;font-family:'Roboto',sans-serif;position:relative;">
                    <span onclick="closeTermsModal()" style="position:absolute;top:1px;right:20px;font-size:32px;color:#b30000;cursor:pointer;font-weight:bold;line-height:1;">×</span>
                    <div style="display:grid;grid-template-columns:1fr;gap:24px;max-height:85vh;overflow-y:auto;padding-right:16px;">
                        <h1 style="font-size:32px;color:#1c2526;margin:0 0 16px;font-weight:600;border-bottom:3px solid #e6f0fa;padding-bottom:12px;">Exam Centre Terms and Conditions</h1>
                        <div>
                            <h2 style="font-size:22px;color:#0066cc;margin:0 0 12px;font-weight:500;">Syllabus/Subject/Unit/Option Codes</h2>
                            <p style="font-size:15px;color:#37474f;line-height:1.8;margin:0 0 12px;">You will find Syllabus/Unit Code/Option Codes on each subject specification on the relevant Examination Board sites.</p>
                            <p style="font-size:15px;color:#37474f;line-height:1.8;margin:0 0 12px;">Please ensure you give the exact title of each module/unit and its entry code, as per the specifications.</p>
                            <p style="font-size:15px;color:#37474f;line-height:1.8;margin:0 0 12px;">Please note that it is your responsibility to provide us with the correct codes as Frobel cannot be held responsible for any mistakes made on the registration form.</p>
                            <p style="font-size:15px;color:#37474f;line-height:1.8;margin:0 0 12px;">Please state the tier (Higher or Foundation) for GCSE/IGCSE exams if applicable to your subject.</p>
                        </div>
                        <div>
                            <h2 style="font-size:22px;color:#0066cc;margin:0 0 12px;font-weight:500;">Entry Fee and Deadline(s)</h2>
                            <p style="font-size:15px;color:#37474f;line-height:1.8;margin:0 0 12px;">Our aim at Frobel is to keep prices competitive whilst taking into account any changes to the exam system and regulations.</p>
                            <p style="font-size:15px;color:#37474f;line-height:1.8;margin:0 0 12px;">Candidates must submit their entries in an accurate and timely way to enable Frobel to issue statements of entry and examination results on time. Any entry submission that does not comply with entry rules will be rejected.</p>
                            <p style="font-size:15px;color:#37474f;line-height:1.8;margin:0 0 12px;">Frobel actively encourages candidates to submit their entries on time. This avoids incurring additional costs and allows us sufficient time to review the entry.</p>
                            <p style="font-size:15px;color:#37474f;line-height:1.8;margin:0 0 12px;">Candidates should be aware that Frobel may refuse late and very late entries for some qualifications. This will happen if there is a risk to the integrity and security of the examination or assessment, in the processing of timely results.</p>
                            <p style="font-size:15px;color:#37474f;line-height:1.8;margin:0 0 12px;">The Late Exam Entry Deadline for all qualifications begins to apply from the start of February. Very Late Fees will apply from the start of March. For precise Late Fee and Very Late Fee dates, contact the Exams Officer. Double or Triple exam fee rates are charged for Late Fees or Very Late Fees. Please see further information under our &lsquo;Fees and Deadlines&rsquo; section of our website.</p>
                            <p style="font-size:15px;color:#37474f;line-height:1.8;margin:0 0 12px;">Once the entry deadline has passed, we can attempt to register you with the exam board. However, for very late entries, if the exam board does not accept a candidate&rsquo;s entry, Frobel will update the candidate within 48 hours.</p>
                            <p style="font-size:15px;color:#37474f;line-height:1.8;margin:0 0 12px;">The table below provides key information on entry terminology:</p>
                            <table style="width:100%;border-collapse:collapse;margin:16px 0;background:#f9fbfd;border-radius:8px;overflow:hidden;">
                                <thead><tr style="background:#e6f0fa;">
                                    <th style="border:1px solid #ccd6dd;padding:14px;font-size:15px;color:#1c2526;width:30%;">Term used in Ts and Cs</th>
                                    <th style="border:1px solid #ccd6dd;padding:14px;font-size:15px;color:#1c2526;width:70%;">Definition of Term used</th>
                                </tr></thead>
                                <tbody>
                                    <tr><td style="border:1px solid #ccd6dd;padding:14px;font-size:14px;color:#37474f;">Entry Deadline</td><td style="border:1px solid #ccd6dd;padding:14px;font-size:14px;color:#37474f;">The final date that entries can be received and processed by Frobel Learning without incurring additional charges.</td></tr>
                                    <tr><td style="border:1px solid #ccd6dd;padding:14px;font-size:14px;color:#37474f;">Late Fee Date</td><td style="border:1px solid #ccd6dd;padding:14px;font-size:14px;color:#37474f;">The date from which all entries and amendments will incur a Late Fee charge. The Late Fee is equivalent to 2 times the Entry Fee for that qualification (or unit).</td></tr>
                                    <tr><td style="border:1px solid #ccd6dd;padding:14px;font-size:14px;color:#37474f;">Very Late Fee Date</td><td style="border:1px solid #ccd6dd;padding:14px;font-size:14px;color:#37474f;">The date from which all entries and amendments will incur a very Late Fee charge. The Very Late Fee is equivalent to 3 times the Entry Fee for that qualification (or unit). Please note, any application processed at/after this stage can still be withdrawn subject to T&C&rsquo;s BUT no refunds will be issued.</td></tr>
                                </tbody>
                            </table>
                        </div>
                        <div>
                            <h2 style="font-size:22px;color:#0066cc;margin:0 0 12px;font-weight:500;">Statement of Entry</h2>
                            <p style="font-size:15px;color:#37474f;line-height:1.8;margin:0 0 12px;">A Statement of Entry will be given to candidates once the registration and payment have been processed. Candidates must check this carefully for any errors and notify the examination officer at Frobel as soon as possible.</p>
                            <p style="font-size:15px;color:#37474f;line-height:1.8;margin:0 0 12px;">For convenience, an individual examination timetable will also be issued to the candidate. If a candidate is registered for two examinations and they clash on the timetable (i.e., same day and time), then the candidate will take one examination after the other. They will be given a short break between exams and will be supervised by centre staff.</p>
                            <p style="font-size:15px;color:#37474f;line-height:1.8;margin:0 0 12px;">Please note, for all examinations taken at Frobel, candidates must bring their Statement of Entry and photo identification (passport/driver&rsquo;s license); these will be checked by the invigilator before the exam.</p>
                        </div>
                        <div>
                            <h2 style="font-size:22px;color:#0066cc;margin:0 0 12px;font-weight:500;">Chargeable Amendments</h2>
                            <p style="font-size:15px;color:#37474f;line-height:1.8;margin:0 0 12px;">Frobel can change the personal details for candidates entered for exam qualifications, up to the Certificate Printing Deadlines at an additional charge of &pound;35.</p>
                            <p style="font-size:15px;color:#37474f;line-height:1.8;margin:0 0 12px;">If a candidate&rsquo;s personal details are amended after the Certificate Printing Deadlines, a charge will be applied to reflect the additional time and materials required to issue a revised certificate. Please note that personal details may only be amended up to 12 months after certificate issue. If candidates wish to amend personal details after this date, they will need to follow the replacement certificate process.</p>
                        </div>
                        <div>
                            <h2 style="font-size:22px;color:#0066cc;margin:0 0 12px;font-weight:500;">Entry Withdrawal</h2>
                            <p style="font-size:15px;color:#37474f;line-height:1.8;margin:0 0 12px;">A full refund (minus admin fee of 10%) is available if cancelled before the standard entry deadline.</p>
                            <p style="font-size:15px;color:#37474f;line-height:1.8;margin:0 0 12px;">After the first entry deadline, candidates cannot receive a refund for any absences or withdrawal from exams, for any reason. Refunds will not be issued, and you may incur a further admin fee.</p>
                            <p style="font-size:15px;color:#37474f;line-height:1.8;margin:0 0 12px;">Candidates may withdraw their exam registration before the first entry deadline of the exam entry; however, this will incur a charge/deduction of &pound;25 per entry.</p>
                            <p style="font-size:15px;color:#37474f;line-height:1.8;margin:0 0 12px;">There is no refund given for any withdrawal from Late Fee Entries or Very Late Fee Entries, for any reason.</p>
                        </div>
                        <div>
                            <h2 style="font-size:22px;color:#0066cc;margin:0 0 12px;font-weight:500;">Re-Marking</h2>
                            <p style="font-size:15px;color:#37474f;line-height:1.8;margin:0 0 12px;">If you feel your paper was not marked correctly, you can request to have it remarked. This is referred to as &lsquo;Reviews of Results&rsquo; (RoR). There are options when it comes to remarking:</p>
                            <ul style="font-size:15px;color:#37474f;line-height:1.8;padding-left:24px;margin:0 0 12px;">
                                <li style="margin-bottom:8px;">A clerical check &ndash; where the paper is checked to see if any marks were missed during counting. An examiner will review the paper/recording again to identify genuine marking errors or unreasonable marking.</li>
                                <li style="margin-bottom:8px;">It is important to note that your grade can go down as well as up.</li>
                                <li style="margin-bottom:8px;">A review is the standard speed service for any student.</li>
                                <li style="margin-bottom:8px;">If the student has a university place pending, we advise that you request a priority review of marking (summer series only).</li>
                                <li style="margin-bottom:8px;">You can request these services for individual units or components.</li>
                                <li style="margin-bottom:8px;">We at Frobel Exam Centre charge an administration fee plus the exam boards&rsquo; fee for carrying out the review of marking; for this service, fees can vary depending on the exam board.</li>
                                <li style="margin-bottom:8px;">You can only request a review of marking once for a paper. To do this, fill in the student written consent form on our website (Post Results Services Booklet June 2018), and keep it for six months after the outcome of the enquiry or subsequent appeal.</li>
                            </ul>
                        </div>
                        <div>
                            <h2 style="font-size:22px;color:#0066cc;margin:0 0 12px;font-weight:500;">Re-Marking Timescale</h2>
                            <ul style="font-size:15px;color:#37474f;line-height:1.8;padding-left:24px;margin:0 0 12px;">
                                <li style="margin-bottom:8px;">Priority review of marking (Service P2): Up to 15 days</li>
                                <li style="margin-bottom:8px;">Review of marking (Service 2): Up to 20 days</li>
                                <li style="margin-bottom:8px;">Clerical check (Service 1): Up to 10 days</li>
                            </ul>
                            <p style="font-size:15px;color:#37474f;line-height:1.8;margin:0 0 12px;">The exam board will email our administrator. In the unlikely event that your outcome is a change of two grades or more, you can ask for feedback from certain exam boards.</p>
                            <p style="font-size:15px;color:#37474f;line-height:1.8;margin:0 0 12px;">Frobel&rsquo;s Exams Officer can request for the exam board to return your marked question paper, on your behalf. This service is sometimes called an &lsquo;Access to Script&rsquo; request, which comes at an additional cost.</p>
                            <p style="font-size:15px;color:#37474f;line-height:1.8;margin:0 0 12px;">All correspondence relating to the above should be sent to: <a href="mailto:exams@londonexamcentre.co.uk" style="color:#0066cc;font-weight:500;">exams@londonexamcentre.co.uk</a></p>
                        </div>
                    </div>
                    <div style="text-align:right;margin-top:20px;">
                        <button onclick="closeTermsModal()" style="background:#b30000;border:none;color:#fff;padding:12px 28px;border-radius:8px;font-size:15px;font-weight:500;cursor:pointer;">Close</button>
                    </div>
                </div>
            </div>

            {{-- Signature --}}
            <div class="lec-section-title" style="margin-top:4px;">
                <i class="fas fa-signature sessionFAS"></i>
                <div>
                    <h2>Signature</h2>
                    <p>Accept the terms above to enable the signature canvas</p>
                </div>
            </div>
            <div class="lec-form-row cols-2">
                <div class="lec-field-group">
                    <label class="lec-label"><i class="fas fa-calendar-alt sessionFAS"></i> Form Fill Date</label>
                    <input type="text" class="lec-input" id="formFillDate" name="formFillDate" readonly
                        value="{{ \Carbon\Carbon::now()->format('Y-m-d') }}">
                </div>
                <div class="lec-field-group">
                    <label class="lec-label"><i class="fas fa-pen-nib sessionFAS"></i> Sign here</label>
                    <div class="lec-sig-wrap disabled" id="sigWrap">
                        <canvas id="signatureCanvas" style="width:100%;height:160px;"></canvas>
                    </div>
                    <input type="hidden" id="signature" name="signature">
                    <div id="signatureDisabledMsg" style="font-size:11px;color:#e74c3c;margin-top:5px;text-align:center;">
                        <i class="fas fa-lock"></i> Accept Terms &amp; Conditions to unlock signature
                    </div>
                    <button type="button" id="clearSignature" class="lec-btn lec-btn-secondary" style="margin-top:8px;padding:6px 14px;font-size:12px;" disabled>
                        <i class="fas fa-eraser"></i> Clear Signature
                    </button>
                </div>
            </div>

            {{-- Submit --}}
            <div class="lec-nav-row">
                <div style="display:flex;gap:10px;flex-wrap:wrap;">
                    <button type="button" class="lec-btn lec-btn-secondary" id="backToStep2">
                        <i class="fas fa-arrow-left"></i> Back
                    </button>
                    <button type="button" class="lec-btn lec-btn-secondary lec-save-draft" title="Save your progress on this device and finish later">
                        <i class="fas fa-floppy-disk"></i> Save &amp; Resume Later
                    </button>
                </div>
                <button type="submit" class="lec-btn lec-btn-success submitNow mainHeadning" id="submitButton" style="display:none;">
                    <i class="fas fa-lock"></i> Continue to Secure Checkout
                </button>
            </div>
        </div>{{-- /step3 --}}

    </form>
</div>


@include('student.historySpecialExam.publicPageForHistoryPaperJs')
@include('student.historySpecialExam.AgeValidation')


<script>
document.addEventListener('DOMContentLoaded', function() {
    const canvas        = document.getElementById('signatureCanvas');
    const ctx           = canvas.getContext('2d');
    const termsCheckbox = document.getElementById('termsCheckbox');
    const clearButton   = document.getElementById('clearSignature');
    const submitButton  = document.getElementById('submitButton');
    const signatureInput= document.getElementById('signature');
    const sigWrap       = document.getElementById('sigWrap');
    let isDrawing = false;
    let hasSignature = false;
    let dpr = 1;

    function resizeCanvas() {
        dpr = window.devicePixelRatio || 1;
        canvas.width  = Math.round(canvas.offsetWidth  * dpr);
        canvas.height = Math.round(canvas.offsetHeight * dpr);
        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
        ctx.lineWidth   = 2;
        ctx.strokeStyle = '#2c3e50';
        ctx.lineCap     = 'round';
        ctx.lineJoin    = 'round';
    }
    resizeCanvas();
    window.addEventListener('resize', resizeCanvas);
    // Expose so the stepper can re-size the canvas once step 3 becomes visible
    window.resizeSignatureCanvas = resizeCanvas;

    canvas.style.pointerEvents = 'none';
    canvas.style.touchAction   = 'none';
    clearButton.disabled = true;
    submitButton.style.display = 'none';

    const signatureMsg = document.getElementById('signatureDisabledMsg');

    //  Helper: should the submit button be visible right now? 
    // Online: needs terms + signature. Offline: needs terms only (no signature).
    function refreshSubmitButtonVisibility() {
        const isOffline = document.getElementById('payOffline')?.checked;
        const termsOk   = termsCheckbox && termsCheckbox.checked;
        const sigOk     = signatureInput && signatureInput.value && signatureInput.value.startsWith('data:image');
        if (isOffline) {
            submitButton.style.display = termsOk ? 'inline-flex' : 'none';
        } else {
            submitButton.style.display = (termsOk && sigOk) ? 'inline-flex' : 'none';
        }
    }
    window.refreshSubmitButtonVisibility = refreshSubmitButtonVisibility;

    termsCheckbox.addEventListener('change', function() {
        if (this.checked) {
            canvas.style.pointerEvents = 'auto';
            sigWrap.classList.remove('disabled');
            clearButton.disabled = false;
            if (signatureMsg) signatureMsg.style.display = 'none';
        } else {
            canvas.style.pointerEvents = 'none';
            sigWrap.classList.add('disabled');
            clearButton.disabled = true;
            ctx.clearRect(0, 0, canvas.offsetWidth, canvas.offsetHeight);
            signatureInput.value = '';
            hasSignature = false;
            if (signatureMsg) signatureMsg.style.display = 'block';
        }
        refreshSubmitButtonVisibility();
    });

    function getCanvasCoordinates(event) {
        const rect = canvas.getBoundingClientRect();
        return { x: event.clientX - rect.left, y: event.clientY - rect.top };
    }
    function isPointInsideCanvas(point) {
        return point.x >= 0 && point.y >= 0 && point.x <= canvas.offsetWidth && point.y <= canvas.offsetHeight;
    }
    function clampPoint(point) {
        return { x: Math.max(0, Math.min(point.x, canvas.offsetWidth)), y: Math.max(0, Math.min(point.y, canvas.offsetHeight)) };
    }
    function startDrawing(event) {
        if (!termsCheckbox.checked) {
            Swal.fire({ icon:'warning', title:'Action Required', text:'Please accept the Terms and Conditions to enable signature.', confirmButtonColor:'#57afbfd6' });
            return;
        }
        const point = getCanvasCoordinates(event);
        if (!isPointInsideCanvas(point)) return;
        isDrawing = true;
        const coords = clampPoint(point);
        ctx.beginPath();
        ctx.moveTo(coords.x, coords.y);
        event.preventDefault();
    }
    function draw(event) {
        if (!isDrawing || !termsCheckbox.checked) return;
        const coords = clampPoint(getCanvasCoordinates(event));
        ctx.lineTo(coords.x, coords.y);
        ctx.stroke();
        hasSignature = true;
        updateSignature();
        event.preventDefault();
    }
    function stopDrawing() {
        if (isDrawing) {
            isDrawing = false;
            updateSignature();
            refreshSubmitButtonVisibility();
        }
    }
    function updateSignature() {
        signatureInput.value = hasSignature ? canvas.toDataURL('image/png') : '';
        if (!hasSignature) submitButton.style.display = 'none';
        signatureInput.dispatchEvent(new Event('signatureUpdated', { bubbles: true }));
    }

    if (window.PointerEvent) {
        canvas.addEventListener('pointerdown', function(event) { startDrawing(event); if (isDrawing) canvas.setPointerCapture(event.pointerId); });
        canvas.addEventListener('pointermove', draw);
        canvas.addEventListener('pointerup', stopDrawing);
        canvas.addEventListener('pointercancel', stopDrawing);
        canvas.addEventListener('pointerleave', stopDrawing);
    } else {
        canvas.addEventListener('mousedown', startDrawing);
        canvas.addEventListener('mousemove', draw);
        canvas.addEventListener('mouseup', stopDrawing);
        canvas.addEventListener('mouseout', stopDrawing);
        canvas.addEventListener('touchstart', function(e) { if (e.touches && e.touches.length) startDrawing(e.touches[0]); }, { passive: false });
        canvas.addEventListener('touchmove',  function(e) { if (e.touches && e.touches.length) draw(e.touches[0]); }, { passive: false });
        canvas.addEventListener('touchend', stopDrawing);
        canvas.addEventListener('touchcancel', stopDrawing);
    }

    clearButton.addEventListener('click', () => {
        ctx.clearRect(0, 0, canvas.offsetWidth, canvas.offsetHeight);
        hasSignature = false;
        signatureInput.value = '';
        refreshSubmitButtonVisibility();
    });
});
</script>

{{--
     STEPPER NAVIGATION + BASKET REVIEW
════ --}}
<script>
document.addEventListener('DOMContentLoaded', function() {
    function setStep(n) {
        [1,2,3].forEach(function(i) {
            var panel = document.getElementById('step'+i);
            var bar   = document.getElementById('stepBar'+i);
            if (!panel || !bar) return;
            panel.style.display = (i === n) ? 'block' : 'none';
            panel.classList.toggle('active', i === n);
            bar.classList.remove('active','done');
            if (i < n)  bar.classList.add('done');
            if (i === n) bar.classList.add('active');
        });
        // Re-init the signature canvas now that step 3 is visible.
        // Must use requestAnimationFrame  the panel was display:none so offsetWidth/offsetHeight
        // are 0 until the browser reflows after the display change. Without rAF, canvas stays 0×0
        // and all drawing is silently discarded.
        if (n === 3 && typeof window.resizeSignatureCanvas === 'function') {
            requestAnimationFrame(function() {
                window.resizeSignatureCanvas();
            });
        }
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    // Step 1 â†’ 2
    document.getElementById('nextToStep2').addEventListener('click', function() {
        if (!basket || basket.length === 0) {
            Swal.fire({ icon:'warning', title:'Basket is empty', text:'Please add at least one exam subject before continuing.', confirmButtonColor:'#F87A14' });
            return;
        }
        setStep(2);
    });

    // Step 2 â†’ 1
    document.getElementById('backToStep1').addEventListener('click', function() { setStep(1); });

    // Step 2 â†’ 3
    document.getElementById('nextToStep3').addEventListener('click', function() {
        // Basic step-2 validation
        var firstName = document.getElementById('firstName').value.trim();
        var surname   = document.getElementById('surname').value.trim();
        var dob       = document.getElementById('dob').value;
        var gender    = document.getElementById('gender').value;
        var email     = document.getElementById('email').value.trim();
        var contact   = document.getElementById('contactNumber').value.trim();
        var missing   = [];
        if (!firstName) missing.push('First Name');
        if (!surname)   missing.push('Surname');
        if (!dob)       missing.push('Date of Birth');
        if (!gender)    missing.push('Gender');
        var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!email)                   missing.push('Email Address');
        else if (!emailPattern.test(email)) missing.push('Valid Email Address');
        if (!contact) missing.push('Contact Number');
        if (missing.length > 0) {
            Swal.fire({
                icon:'error', title:'Missing Details',
                html:'<div style="text-align:left;padding:8px;"><strong>Please complete:</strong><br><br><ol style="padding-left:18px;">' +
                    missing.map(function(m){ return '<li style="margin-bottom:6px;">'+m+'</li>'; }).join('') +
                    '</ol></div>',
                confirmButtonColor:'#F87A14', width:'500px'
            });
            return;
        }
        window.buildCandidateSummary();
        buildReviewBasket();
        // Sync conditional supporting-docs row before showing Step 3
        if (typeof window.toggleExplanation === 'function') window.toggleExplanation();
        setStep(3);
    });

    // Step 3 â†’ 2
    document.getElementById('backToStep2').addEventListener('click', function() { setStep(2); });

    // Expose step navigation so the review Edit buttons can use it
    window.lecSetStep = setStep;
    // Exposed for the save/resume draft facility (rebuild review after resume)
    window.buildReviewBasket = buildReviewBasket;

    // Edit buttons on the registration summary
    window.editCandidateDetails = function() { setStep(2); document.getElementById('candidate-details').scrollIntoView({behavior:'smooth',block:'start'}); };
    window.editBooking = function() { setStep(1); };

    // Build the candidate details summary on the review panel
    function reviewField(label, value) {
        return '<div class="lec-review-field"><div class="lec-review-field-label">'+label+'</div><div class="lec-review-field-value">'+
            (value !== '' && value !== null && value !== undefined ? value : '<span style="color:#b0bac8;"></span>')+'</div></div>';
    }
    function val(id) { var el = document.getElementById(id); return el ? String(el.value || '').trim() : ''; }

    window.buildCandidateSummary = function() {
        var container = document.getElementById('lecReviewCandidate');
        if (!container) return;

        var aaSelect   = document.getElementById('accessArrangement');
        var aaTypes    = [];
        var typeLabels = { '25_extra_time':'25% extra time','more_than_25_extra_time':'More than 25% extra time','supervised_rest_breaks':'Supervised rest breaks','alternative_rooming':'Alternative rooming' };
        document.querySelectorAll('input[name="access_arrangement_types[]"]:checked').forEach(function(cb){ aaTypes.push(typeLabels[cb.value] || cb.value); });

        var gender = val('gender'); gender = gender === 'male' ? 'Male' : (gender === 'female' ? 'Female' : gender);
        var prevExamsMap = { yes:'Yes', no:'No', unsure:'Not sure' };
        var aaText = !aaSelect || !aaSelect.value || aaSelect.value === 'no' ? 'None'
            : (aaSelect.value === 'not_sure' ? 'Not sure' : (aaTypes.length ? aaTypes.join(', ') : 'Yes  no type selected'));
        var medSelect = document.getElementById('medicalSelect');
        var medText = medSelect && medSelect.value === 'yes' ? 'Yes  ' + (val('medicalCondition') || 'details provided') : 'No';

        var html = '';
        html += reviewField('Full name', (val('firstName') + ' ' + val('surname')).trim());
        html += reviewField('Date of birth', val('dob'));
        html += reviewField('Gender', gender);
        html += reviewField('Email address', val('email'));
        html += reviewField('Contact number', val('contactNumber'));
        if (val('emergencyContact')) html += reviewField('Emergency contact', val('emergencyContact'));
        html += reviewField('Address', [val('addressLine1'), val('addressLine2')].filter(Boolean).join(', '));
        html += reviewField('Postcode', val('postcode'));
        if (val('uln')) html += reviewField('ULN', val('uln'));
        html += reviewField('Exam session', val('session'));
        html += reviewField('Previously taken UK exams', prevExamsMap[val('prevUkExams')] || 'No');
        if (val('prevUkExams') === 'yes' && val('uciNumber')) html += reviewField('UCI number', val('uciNumber'));
        html += reviewField('Access arrangements', aaText);
        html += reviewField('Medical / safeguarding', medText);
        // Predicted Grades & UCAS Reference flat fee (Step 1 card)
        var predYes = document.getElementById('predFlatYes');
        if (predYes && predYes.checked) html += reviewField('Predicted Grades &amp; UCAS Reference', 'Yes  £150.00 flat fee (once per candidate)');
        container.innerHTML = html;
    };

    // Make Mock Exam fee lookup available to the review summary before it renders.
    // This script appears before the subject/basket script, so the review must not
    // depend on a helper that is assigned later during page execution.
    const lecReviewMockExamFees = @json($mockExamFeeMap);
    window.lecMockExamFeeFor = function (qualification) {
        if (!qualification) return null;
        const q = String(qualification).toLowerCase().trim();
        const feeMap = lecReviewMockExamFees || window._lecMockExamFees || {};

        // Step 1: Exact case-insensitive match — picks up custom groups (e.g. "IGCSE (9-1)")
        const exactKey = Object.keys(feeMap).find(k => k.toLowerCase().trim() === q);
        if (exactKey !== undefined) {
            const fee = Number(feeMap[exactKey]);
            return Number.isFinite(fee) ? fee : null;
        }

        // Step 2: Semantic fallback for standard variants
        const normalize = v => String(v).toLowerCase().replace(/[^a-z0-9]/g, '');
        let group = null;
        // Exact variants only — variants with brackets (e.g. IGCSE (9-1), GCSE (9-1)) need their own row
        if (q === 'igcse' || q === 'international gcse') group = 'IGCSE';
        else if (q === 'gcse')                           group = 'GCSE';
        else if (q === 'as' || q.startsWith('as level') || q.startsWith('as-level')) group = 'AS';
        else if (q.startsWith('a level') || q.startsWith('a-level'))  group = 'A-Level';

        if (!group) return null;
        const key = Object.keys(feeMap).find(k => normalize(k) === normalize(group));
        if (key === undefined) return null;
        const fee = Number(feeMap[key]);
        return Number.isFinite(fee) ? fee : null;
    };

    // Build the read-only basket summary on the review panel
    function buildReviewBasket() {
        var container = document.getElementById('lecReviewBasket');
        if (!basket || !basket.length) {
            container.innerHTML = '<p style="color:#8090a0;font-size:13px;text-align:center;margin:0;">No subjects added.</p>';
            document.getElementById('lecReviewTotal').textContent = '£0.00';
            return;
        }
        var html = '';
        var grandTotal = 0;
        var hasTBC = false;
        var chargedNeaKeys = {};

        //  Helper: format pence to £ string 
        function fmt(n) {
            return '£' + Number(n).toLocaleString('en-GB', {minimumFractionDigits:2, maximumFractionDigits:2});
        }

        //  Helper: build one line row 
        function lineRow(label, sublabel, priceStr, isTBC, isAddon) {
            var labelColor  = isAddon ? '#374766'       : '#1e2a3a';
            var labelWeight = isAddon ? '600'           : '700';
            var priceColor  = isTBC   ? '#e67e22'       : (isAddon ? '#1976D2' : 'var(--lec-brand,#F87A14)');
            var iconHtml    = isAddon ? '<span style="color:#1976D2;margin-right:5px;font-size:11px;"></span>' : '';
            return '<div class="lec-review-item" style="' + (isAddon ? 'padding:5px 0 5px 16px;border-bottom:1px dashed #dde3f0;' : '') + '">' +
                '<div style="flex:1;min-width:0;">' +
                    '<div style="font-size:' + (isAddon?'12px':'13px') + ';font-weight:' + labelWeight + ';color:' + labelColor + ';">' + iconHtml + label + '</div>' +
                    (sublabel ? '<div style="font-size:11px;color:#8090a0;margin-top:2px;">' + sublabel + '</div>' : '') +
                '</div>' +
                '<div style="font-size:' + (isAddon?'12px':'14px') + ';font-weight:800;color:' + priceColor + ';white-space:nowrap;padding-left:10px;">' + priceStr + '</div>' +
            '</div>';
        }

        basket.forEach(function(item) {
            //  Base subject fee 
            var baseAmt = item.entryType === 'practical_only'
                ? Number(item.practical_endorsement_fee || 0)
                : (item.entryType === 'written_practical'
                    ? Number(item.amount || 0) + Number(item.practical_endorsement_fee || 0)
                    : item.amount);
            var basePriceStr = baseAmt === null ? 'Price TBC' : fmt(baseAmt);
            if (baseAmt === null) hasTBC = true; else grandTotal += Number(baseAmt);

            var subLabel = (item.board||'') + ' &middot; ' + (item.code||'');
            if (item.optionCode)    subLabel += ' &middot; Option: ' + item.optionCode;
            if (item.historyPaper2) subLabel += ' &middot; Paper 2: ' + item.historyPaper2.split(':')[0];
            var entryLabel = item.entryType === 'written_practical' ? 'Written + Practical' : (item.entryType === 'practical_only' ? 'Practical only' : 'Written examination');
            subLabel += ' &middot; Entry: ' + entryLabel + ' &middot; Tier: ' + (item.tier||'N/A') + ' &middot; NEA: ' + (item.nea||'N/A');

            html += lineRow((item.qualification||'') + ' &mdash; ' + (item.subject||''), subLabel, basePriceStr, baseAmt===null, false);

            //  NEA (Frobel's) fee  charged once per unique subject 
            if (item.nea === "Frobel's NEA" && item.nea_fee !== null && Number(item.nea_fee) > 0) {
                var neaKey = [item.board, item.qualification, item.code, item.subject].join('|');
                if (!chargedNeaKeys[neaKey]) {
                    chargedNeaKeys[neaKey] = true;
                    grandTotal += Number(item.nea_fee);
                    html += lineRow("Frobel's NEA Support", null, fmt(item.nea_fee), false, true);
                }
            }

            //  Practical Endorsement fee  separate only for Written entry 
            if (item.entryType === 'written' && item.nea === 'Buy Practical' && item.practical_endorsement_fee !== null && Number(item.practical_endorsement_fee) > 0) {
                var pracKey = [item.board, item.qualification, item.code, item.subject].join('|');
                if (!chargedNeaKeys[pracKey]) {
                    chargedNeaKeys[pracKey] = true;
                    grandTotal += Number(item.practical_endorsement_fee);
                    html += lineRow('Practical Endorsement', null, fmt(item.practical_endorsement_fee), false, true);
                }
            }

            //  Mock exam fee 
            if (item.mockExam) {
                var mf = typeof window.lecMockExamFeeFor === 'function' ? window.lecMockExamFeeFor(item.qualification) : null;
                if (mf !== null) { grandTotal += mf; html += lineRow('Mock Exam', null, fmt(mf), false, true); }
                else             { hasTBC = true;    html += lineRow('Mock Exam', null, 'Price TBC', true, true); }
            }
        });

        //  Predicted Grades flat fee (once per candidate) 
        var predYes = document.getElementById('predFlatYes');
        if (predYes && predYes.checked) {
            grandTotal += 150.00;
            html += '<div class="lec-review-item" style="padding:7px 0;border-bottom:1px dashed #dde3f0;">' +
                '<div style="flex:1;min-width:0;">' +
                    '<div style="font-size:12px;font-weight:600;color:#374766;">' +
                        '<span style="color:#1976D2;margin-right:5px;font-size:11px;"></span>' +
                        'Predicted Grades &amp; UCAS Reference' +
                    '</div>' +
                    '<div style="font-size:11px;color:#8090a0;margin-top:2px;">Once per candidate  flat fee</div>' +
                '</div>' +
                '<div style="font-size:12px;font-weight:800;color:#1976D2;white-space:nowrap;padding-left:10px;">' + fmt(150.00) + '</div>' +
            '</div>';
        }

        //  Subtotal divider + grand total row 
        html += '<div style="display:flex;align-items:center;justify-content:space-between;' +
            'margin-top:14px;padding:11px 14px;border-radius:8px;' +
            'background:color-mix(in srgb,var(--lec-brand,#F87A14) 8%,white);font-weight:700;color:#1e2a3a;">' +
            '<span style="font-size:13px;">Subtotal</span>' +
            '<strong style="font-size:17px;color:var(--lec-brand,#F87A14);">' +
                (hasTBC ? 'Price TBC' : fmt(grandTotal)) +
            '</strong>' +
        '</div>';

        container.innerHTML = html;

        // Keep the review total badge in sync
        var reviewTotalEl = document.getElementById('lecReviewTotal');
        if (reviewTotalEl) reviewTotalEl.textContent = hasTBC ? 'Price TBC' : fmt(grandTotal);
        // Also sync the basket total
        if (typeof window.rebuildBasketTotal === 'function') window.rebuildBasketTotal();
    }
});
</script>

{{--
     MAIN BASKET + FORM LOGIC (unchanged from original)
════ --}}
<script>
$(document).ready(function() {
    // Prevent enter key submission
    $('#examForm input').on('keypress', function(e) {
        if (e.which === 13) { e.preventDefault(); }
    });
    // Prevent default form submission  only submitNow click triggers it
    $('#examForm').on('submit', function(e) { e.preventDefault(); });

    // Qualification, board and subject data supplied by the controller.
    const subjectsBySession = @json($subjectsBySession);
    const optionCodesMap    = @json($optionCodesMap);
    const lecMockExamFees   = @json($mockExamFeeMap);
    window._lecMockExamFees = lecMockExamFees;
    const lecPredictedFees  = @json($predictedGradesFeeMap);

    let sessionData = {};
    const sessionSelect        = document.getElementById('session');
    const qualificationSelect  = document.getElementById('lecQualification');
    const boardSelect          = document.getElementById('lecBoard');
    const subjectSelect        = document.getElementById('lecSubject');
    const subjectCodeSelect    = document.getElementById('lecSubjectCode');
    const basket               = window.basket = [];
    const basketItems          = document.getElementById('lecBasketItems');
    const basketInputs         = document.getElementById('lecBasketInputs');

    function resetSelect(select, placeholder) {
        select.innerHTML = '';
        const option = new Option(placeholder, '');
        option.disabled = true;
        option.selected = true;
        select.add(option);
    }

    function loadSessionOptions() {
        sessionData = subjectsBySession[sessionSelect.value] || {};
        [boardSelect, qualificationSelect, subjectSelect].forEach((select, index) => {
            resetSelect(select, ['Select board', 'Select qualification', 'Select subject'][index]);
        });
        subjectCodeSelect.value = '';
        boardSelect.disabled = !sessionSelect.value;
        qualificationSelect.disabled = true;
        subjectSelect.disabled = true;
        const boards = [...new Set(Object.values(sessionData.boardsByQualification || {}).flat())].sort();
        boards.forEach(board => boardSelect.add(new Option(board, board)));
        updateSelectedSubject();
    }
    sessionSelect.addEventListener('change', loadSessionOptions);
    loadSessionOptions();

    boardSelect.addEventListener('change', function () {
        resetSelect(qualificationSelect, 'Select qualification');
        resetSelect(subjectSelect, 'Select subject');
        subjectCodeSelect.value = '';
        const qualifications = Object.keys(sessionData.boardsByQualification || {})
            .filter(q => (sessionData.boardsByQualification[q] || []).includes(this.value));
        qualifications.forEach(q => qualificationSelect.add(new Option(q, q)));
        qualificationSelect.disabled = !this.value || qualifications.length === 0;
        subjectSelect.disabled = true;
        updateOptionCodes('');
        applySubjectConstraints(this.value, '');
        updateSelectedSubject();
    });

    qualificationSelect.addEventListener('change', function () {
        resetSelect(subjectSelect, 'Select subject');
        subjectCodeSelect.value = '';
        const subjects = sessionData.subjectsByQualificationAndBoard?.[this.value]?.[boardSelect.value] || {};
        Object.keys(subjects).forEach(subject => {
            subjectSelect.add(new Option(subject, subject));
        });
        subjectSelect.disabled = !this.value;
        updateOptionCodes('');
        applySubjectConstraints(boardSelect.value, '');
        updateSelectedSubject();
    });

    subjectSelect.addEventListener('change', function () {
        const details = sessionData.subjectsByQualificationAndBoard?.[qualificationSelect.value]?.[boardSelect.value]?.[this.value];
        subjectCodeSelect.value = details?.code ? String(details.code) : '';
        updateOptionCodes(details?.code ? String(details.code) : '');
        applySubjectConstraints(boardSelect.value, details?.code ? String(details.code) : '');
        updateSelectedSubject();
    });
    document.querySelectorAll('input[name="lecTier"], input[name="lecNea"], input[name="lecEntryType"], #lecMockExam').forEach(input => input.addEventListener('change', function () {
        applySubjectConstraints(boardSelect.value, subjectCodeSelect.value);
        updateSelectedSubject();
    }));

    //  Tier / NEA block visibility  driven entirely by DB values (has_tier, nea_type) 
    // JS has zero opinion on which board/qualification/code requires tier or NEA.
    // The admin sets has_tier and nea_type per subject in /admin/subjects-fees.
    // A-Level and AS-Level are force-excluded from tier in the controller before
    // the data reaches this JS, so no special-casing is needed here.
    const tierBlock = document.getElementById('lecTierBlock');
    const neaBlock  = document.getElementById('lecNeaBlock');

    function applySubjectConstraints(board, code) {
        const details = sessionData.subjectsByQualificationAndBoard
            ?.[qualificationSelect.value]?.[boardSelect.value]?.[subjectSelect.value];

        const hasTier = details?.has_tier === true;
        const neaType = details?.nea_type  || 'N/A';
        const hasNea  = neaType !== 'N/A';
        const entryPanel = document.getElementById('lecEntryPanel');
        const practicalFee = Number(details?.practical_endorsement_fee ?? 0);
        const hasPracticalFee = Number.isFinite(practicalFee) && practicalFee > 0;
        const isPractical = neaType === 'Practical' && hasPracticalFee;
        const hasBaseFee = Number.isFinite(Number(details?.amount)) && Number(details?.amount) > 0;
        const selectedEntry = document.querySelector('input[name="lecEntryType"]:checked')?.value || 'written';
        entryPanel.style.display = details && (hasBaseFee || isPractical) ? '' : 'none';
        document.querySelector('[data-entry-card="written"]').style.display = hasBaseFee ? '' : 'none';
        document.querySelector('[data-entry-card="written_practical"]').style.display = hasBaseFee && isPractical ? '' : 'none';
        document.querySelector('[data-entry-card="practical_only"]').style.display = isPractical ? '' : 'none';
        if (!hasBaseFee && isPractical) {
            document.querySelector('input[name="lecEntryType"][value="practical_only"]').checked = true;
        } else if (!isPractical && selectedEntry !== 'written') {
            document.querySelector('input[name="lecEntryType"][value="written"]').checked = true;
        }

        // Tier block  always visible, disabled when not applicable
        if (tierBlock) {
            tierBlock.style.display = hasTier ? '' : 'none';
            tierBlock.classList.remove('lec-block-disabled');
            if (!hasTier) document.querySelectorAll('input[name="lecTier"]').forEach(r => r.checked = false);
        }

        // NEA block  always visible, disabled when not applicable
        if (neaBlock) {
            const entryNow = document.querySelector('input[name="lecEntryType"]:checked')?.value || 'written';
            neaBlock.style.display = hasNea && entryNow !== 'practical_only' ? '' : 'none';
            neaBlock.classList.remove('lec-block-disabled');
            if (!hasNea) {
                const naRadio = document.querySelector('input[name="lecNea"][value="N/A"]');
                if (naRadio) naRadio.checked = true;
            }
            if (neaType === 'Practical' && ['written_practical','practical_only'].includes(entryNow)) {
                document.querySelector('input[name="lecNea"][value="Buy Practical"]').checked = true;
            }
        }

        // Show/hide Frobel's NEA vs Buy Practical options based on nea_type
        const frobelRow       = document.getElementById('lecNeaFrobel');
        const buyPracticalRow = document.getElementById('lecNeaBuyPractical');
        const carryRow        = document.getElementById('lecNeaCarryForward');
        const naRow           = document.getElementById('lecNeaNA');
        if (frobelRow && buyPracticalRow) {
            const frobelFee = Number(details?.nea_fee ?? 0);
            const practicalFee = Number(details?.practical_endorsement_fee ?? 0);
            const hasFrobelFee = Number.isFinite(frobelFee) && frobelFee > 0;
            const hasPracticalFee = Number.isFinite(practicalFee) && practicalFee > 0;
            const showFrobel = ['Coursework', 'Speaking'].includes(neaType) && hasFrobelFee;
            const currentEntryType = document.querySelector('input[name="lecEntryType"]:checked')?.value || 'written';
            const showPractical = neaType === 'Practical' && hasPracticalFee && ['written','written_practical'].includes(currentEntryType);

            frobelRow.style.display = showFrobel ? '' : 'none';
            buyPracticalRow.style.display = showPractical ? '' : 'none';
            if (neaType === 'Practical') {
                const showChoice = currentEntryType === 'written';
                carryRow.style.display = showChoice ? '' : 'none';
                naRow.style.display = showChoice ? '' : 'none';
                if (currentEntryType === 'written_practical') {
                    document.querySelector('input[name="lecNea"][value="Buy Practical"]').checked = true;
                    document.querySelector('input[name="lecNea"][value="Buy Practical"]').disabled = true;
                } else {
                    document.querySelector('input[name="lecNea"][value="Buy Practical"]').disabled = false;
                }
            }

            const frobelLabel = frobelRow.querySelector('span');
            if (frobelLabel) frobelLabel.textContent = "Frobel's NEA support (+" + money(frobelFee) + ")";
            const practicalLabel = buyPracticalRow.querySelector('span');
            if (practicalLabel) practicalLabel.textContent = 'Buy Practical Endorsement (+' + money(practicalFee) + ')';

            if (!showFrobel && frobelRow.querySelector('input[type="radio"]')?.checked) {
                const naRadio = document.querySelector('input[name="lecNea"][value="N/A"]');
                if (naRadio) naRadio.checked = true;
            }
            if (!showPractical && currentEntryType === 'written' && buyPracticalRow.querySelector('input[type="radio"]')?.checked) {
                const naRadio = document.querySelector('input[name="lecNea"][value="N/A"]');
                if (naRadio) naRadio.checked = true;
            }
        }

        document.getElementById('lecMockPanel').style.display = details ? '' : 'none';
        const mockFee = details ? mockExamFeeFor(qualificationSelect.value) : null;
        document.getElementById('lecMockPanel').style.display = (details && mockFee !== null) ? '' : 'none';
        document.getElementById('lecMockFee').textContent = mockFee !== null ? '+ ' + money(mockFee) : '';
        // Update NEA block title to reflect type
        const neaTitle = document.getElementById('lecNeaTitle');
        if (neaTitle) {
            if (neaType === 'Speaking') {
                neaTitle.innerHTML = '<i class="fas fa-microphone"></i> NEA  Speaking Exam';
                document.querySelector('#lecNeaNA').lastChild.textContent = ' Not applicable';
                document.querySelector('#lecNeaCarryForward').lastChild.textContent = ' Carry forward existing NEA';
            } else if (neaType === 'Coursework') {
                neaTitle.innerHTML = '<i class="fas fa-file-alt"></i> NEA  Coursework';
                document.querySelector('#lecNeaNA').lastChild.textContent = ' Not applicable';
                document.querySelector('#lecNeaCarryForward').lastChild.textContent = ' Carry forward existing NEA';
            } else if (neaType === 'Practical') {
                neaTitle.innerHTML = '<i class="fas fa-flask"></i> Practical Endorsement';
                document.querySelector('#lecNeaNA').lastChild.textContent = ' No new practical endorsement requested';
                document.querySelector('#lecNeaCarryForward').lastChild.textContent = ' Carry forward existing endorsement';
            } else {
                neaTitle.innerHTML = '<i class="fas fa-file-alt"></i> NEA (Non-Exam Assessment)';
            }
        }
    }

    //  Option Code dropdown logic 
    const optionCodeSelect  = document.getElementById('lecOptionCode');
    const optionCodeWrapper = optionCodeSelect ? optionCodeSelect.closest('div') : null;

    function updateOptionCodes(specCode) {
        if (!optionCodeSelect || !optionCodeWrapper) return;
        resetSelect(optionCodeSelect, 'Select option code');
        const codes = (specCode && optionCodesMap[String(specCode)]) ? optionCodesMap[String(specCode)] : [];
        if (codes.length > 0) {
            codes.forEach(c => {
                const str = String(c.entry_code || '');
                let label;
                if (str.includes('/')) {
                    // e.g. 1RA0/ZZ or 7042/1A → show component_name if present, else suffix after /
                    const rawName = String(c.component_name || '').trim().replace(/\s*[\r\n]+\s*/g, ' | ');
                    const suffix  = str.split('/').pop();
                    label = rawName || suffix;
                } else {
                    // CIE-style: e.g. 0985AX → strip leading digits → show "AX"
                    label = str.replace(/^[\d]+/, '') || str;
                }
                optionCodeSelect.add(new Option(label || str, str));
            });
            optionCodeSelect.disabled = false;
            optionCodeWrapper.style.display = '';
        } else {
            optionCodeSelect.disabled = true;
            optionCodeWrapper.style.display = 'none';
        }
    }
    if (optionCodeWrapper) optionCodeWrapper.style.display = 'none';

    //  History Paper 2 dropdown logic 
    const historyPaper2Select  = document.getElementById('lecHistoryPaper2');
    const historyPaper2Wrapper = document.getElementById('lecHistoryPaper2Wrapper');

    const historyPaper2Options = {
        'A': ['2A.1: Anglo-Saxon England and the Anglo-Norman Kingdom, c1053â€“1106','2A.2: England and the Angevin Empire in the reign of Henry II, 1154â€“89'],
        'B': ['2B.1: Luther and the German Reformation, c1515â€“55','2B.2: The Dutch Revolt, c1563â€“1609'],
        'C': ['2C.1: France in revolution, 1774â€“99','2C.2: Russia in revolution, 1894â€“1924'],
        'D': ['2D.1: The unification of Italy, c1830â€“70','2D.2: The unification of Germany, c1840â€“71'],
        'E': ['2E.1: Mao\'s China, 1949â€“76','2E.2: The German Democratic Republic, 1949â€“90'],
        'F': ['2F.1: India, c1914â€“48: the road to independence','2F.2: South Africa, 1948â€“94: from apartheid state to rainbow nation'],
        'G': ['2G.1: The rise and fall of fascism in Italy, c1911â€“46','2G.2: Spain, 1930â€“78: republicanism, Francoism and the re-establishment of democracy'],
        'H': ['2H.1: The USA, c1920â€“55: boom, bust and recovery','2H.2: The USA, 1955â€“92: conformity and challenge'],
    };

    function updateHistoryPaper2(optionCodeValue) {
        if (!historyPaper2Select || !historyPaper2Wrapper) return;
        const isHistory9HI0 = String(optionCodeValue).startsWith('9HI0/') && qualificationSelect.value === 'A Level' && boardSelect.value === 'Pearson';
        const isHistory8HI0 = String(optionCodeValue).startsWith('8HI0/') && qualificationSelect.value === 'AS Level' && boardSelect.value === 'Pearson';
        if ((!isHistory9HI0 && !isHistory8HI0) || !optionCodeValue) {
            historyPaper2Wrapper.style.display = 'none';
            resetSelect(historyPaper2Select, 'Select Paper 2');
            return;
        }
        const rawSuffix   = isHistory9HI0 ? String(optionCodeValue).replace('9HI0/', '') : String(optionCodeValue).replace('8HI0/', '');
        const routeLetter = rawSuffix.charAt(0).toUpperCase();
        const options = historyPaper2Options[routeLetter] || [];
        if (options.length === 0) { historyPaper2Wrapper.style.display = 'none'; resetSelect(historyPaper2Select, 'Select Paper 2'); return; }
        resetSelect(historyPaper2Select, 'Select Paper 2');
        options.forEach(opt => historyPaper2Select.add(new Option(opt, opt)));
        historyPaper2Wrapper.style.display = '';
    }
    if (optionCodeSelect) {
        optionCodeSelect.addEventListener('change', function () { updateHistoryPaper2(this.value); updateSelectedSubject(); });
    }

    function getSelectedDetails() {
        const qualification = qualificationSelect.value;
        const board         = boardSelect.value;
        const subject       = subjectSelect.value;
        const details = sessionData.subjectsByQualificationAndBoard?.[qualification]?.[board]?.[subject];
        return details ? { qualification, board, subject, code: details.code, amount: details.amount, has_tier: details.has_tier, nea_type: details.nea_type ?? 'N/A', nea_fee: details.nea_fee ?? null, practical_endorsement_fee: details.practical_endorsement_fee ?? null } : null;
    }

    function money(value) {
        return '£' + Number(value).toLocaleString('en-GB', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    const NEA_MANDATORY_CODES = []; // legacy  no longer used; NEA is now DB-driven via nea_type
    function isNeaMandatorySubject(code) { return false; } // kept for safety, always false now

    function updateSelectedSubject() {
        const item = getSelectedDetails();
        const tier = document.querySelector('input[name="lecTier"]:checked')?.value || 'N/A';
        const nea = document.querySelector('input[name="lecNea"]:checked')?.value || 'N/A';
        const title = document.getElementById('lecSelectedTitle');
        const meta = document.getElementById('lecSelectedMeta');
        const price = document.getElementById('lecSelectedPrice');
        const addPrice = document.getElementById('lecAddPrice');
        if (!item) {
            title.textContent='Select a subject to view details';
            meta.textContent='Qualification, board and subject code will appear here';
            price.textContent=''; addPrice.textContent='';
            document.getElementById('lecEntryPanel').style.display='none';
            document.getElementById('lecMockPanel').style.display='none';
            return;
        }
        title.textContent=item.qualification+' '+item.subject;
        meta.textContent=item.board+' | '+item.code+(tier!=='N/A'?' | '+tier:'');
        const base=Number(item.amount), prac=Number(item.practical_endorsement_fee??0);
        const validBase=Number.isFinite(base)&&base>0;
        const validPrac=item.nea_type==='Practical'&&Number.isFinite(prac)&&prac>0;
        price.textContent=validBase?money(base):'Price TBC';
        document.getElementById('lecWrittenPrice').textContent=validBase?money(base):'Price TBC';
        document.getElementById('lecWrittenPracticalPrice').textContent=validPrac&&validBase?money(base+prac):'';
        document.getElementById('lecPracticalOnlyPrice').textContent=validPrac?money(prac):'';
        const entry=document.querySelector('input[name="lecEntryType"]:checked')?.value||'written';
        const mock=document.getElementById('lecMockExam').checked;
        const mockFee=mockExamFeeFor(item.qualification);
        let total=entry==='practical_only'?prac:base;
        if(entry==='written_practical') total=base+prac;
        if(entry==='written' && nea==='Buy Practical') total+=prac;
        if(entry==='written' && nea==="Frobel's NEA") total+=Number(item.nea_fee||0);
        if(mock && mockFee!==null) total+=mockFee;
        const hasMissingFee=(mock && mockFee===null) ||
            (entry==='written_practical' && !validPrac) ||
            (entry==='practical_only' && !validPrac) ||
            (entry==='written' && nea==='Buy Practical' && !validPrac) ||
            (entry==='written' && nea==="Frobel's NEA" && !(Number(item.nea_fee)>0));
        addPrice.textContent=!hasMissingFee && Number.isFinite(total) && total>0?money(total):'Price TBC';
        let info='Written examination selected.';
        if(entry==='written_practical') info='Practical Endorsement is included in this entry type.';
        else if(entry==='practical_only') info='Practical Endorsement only. No written examination is included.';
        else if(item.nea_type==='Practical') info=nea==='Carry Forward'?'Carry forward existing endorsement.':nea==='Buy Practical'?'Buy Practical Endorsement will be added to the written examination fee.':'No new practical endorsement requested.';
        else if(nea==='Carry Forward') info='Carry forward your existing NEA.';
        else if(nea==="Frobel's NEA") info="Frobel's NEA support fee will be added.";
        document.getElementById('lecOptionInfo').textContent=info;

        // ── Live basket preview (right panel) ────────────────────────────────
        const preview = document.getElementById('lecSelectionPreview');
        if (!item) { preview.style.display='none'; return; }

        // Product label per sir's naming rule
        var pracLabel = '';
        if (entry === 'practical_only' || entry === 'written_practical' || (entry === 'written' && nea === 'Buy Practical')) {
            var qual2  = (item.qualification||'').toLowerCase();
            var board2 = (item.board||'').toLowerCase();
            if (qual2.includes('gcse') || qual2.includes('igcse')) {
                pracLabel = 'Practicals';
            } else if (board2 === 'cie' || board2.includes('cambridge')) {
                pracLabel = 'Practicals';
            } else {
                pracLabel = 'Practical Endorsement';
            }
        }

        var previewLines = [];
        previewLines.push('<strong style="font-size:12px;color:#1e2a3a;">' + item.qualification + ' ' + item.subject + '</strong>');
        previewLines.push('<span style="color:#8090a0;font-size:11px;">' + item.board + ' &middot; ' + item.code + '</span>');
        if (pracLabel) {
            previewLines.push('<span style="color:#1976D2;font-weight:700;font-size:11px;"><i class="fas fa-flask" style="margin-right:3px;"></i>' + pracLabel + '</span>');
        }
        if (mock && mockFee !== null) {
            previewLines.push('<span style="color:#c95f00;font-weight:700;font-size:11px;"><i class="fas fa-pencil-alt" style="margin-right:3px;"></i>Mock Exam</span>');
        }
        var totalStr = !hasMissingFee && Number.isFinite(total) && total > 0 ? money(total) : 'Price TBC';
        previewLines.push('<span style="font-size:13px;font-weight:800;color:var(--lec-primary);">' + totalStr + '</span>');

        preview.innerHTML = previewLines.join('<br>');
        preview.style.display = 'block';
    }

    function escapeBasketText(value) {
        return String(value ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'}[c]));
    }

    function mockExamFeeFor(qualification) {
        if (!qualification) return null;
        const q = qualification.toLowerCase().trim();
        const feeMap = (typeof lecMockExamFees !== 'undefined' && lecMockExamFees) ? lecMockExamFees : (window._lecMockExamFees || {});

        // Step 1: Exact case-insensitive match — picks up any custom group admin added (e.g. "IGCSE (9-1)")
        const exactKey = Object.keys(feeMap).find(k => k.toLowerCase().trim() === q);
        if (exactKey !== undefined) {
            const fee = Number(feeMap[exactKey]);
            return Number.isFinite(fee) ? fee : null;
        }

        // Step 2: Semantic fallback for standard variants only
        const normalize = v => String(v).toLowerCase().replace(/[^a-z0-9]/g, '');
        let group = null;
        // IGCSE exact variants only — NOT "IGCSE (9-1)" which needs its own row
        if (q === 'igcse' || q === 'international gcse') group = 'IGCSE';
        // GCSE exact variants only — NOT "GCSE (9-1)"
        else if (q === 'gcse')                           group = 'GCSE';
        else if (q === 'as' || q.startsWith('as level') || q.startsWith('as-level')) group = 'AS';
        else if (q.startsWith('a level') || q.startsWith('a-level'))  group = 'A-Level';
        // Anything else → no match → hidden

        if (!group) return null;
        const mappedKey = Object.keys(feeMap).find(k => normalize(k) === normalize(group));
        if (mappedKey === undefined) return null;
        const fee = Number(feeMap[mappedKey]);
        return Number.isFinite(fee) ? fee : null;
    }

    function predictedGradesFeeFor(qualification) {
        if (!qualification) return null;
        const q = qualification.toLowerCase().trim();
        let group;
        if (q.includes('igcse') || q.includes('international gcse')) group = 'IGCSE';
        else if (q.includes('gcse'))  group = 'GCSE';
        else if (q.includes('as level') || q.includes('as-level') || q === 'as') group = 'AS';
        else if (q.includes('a level') || q.includes('a-level') || q === 'a2')   group = 'A-Level';
        else return null;
        const fee = lecPredictedFees[group];
        return (fee !== undefined && fee !== null) ? Number(fee) : null;
    }

    function isPracticalEligible(qualification, subjectName) {
        const q = (qualification || '').toLowerCase().trim();
        const s = (subjectName  || '').toLowerCase().trim();
        const eligible = q.includes('gcse') || q.includes('igcse') || q.includes('international gcse') ||
                         q.includes('a level') || q.includes('a-level') || q === 'a2';
        if (!eligible) return false;
        return s.includes('biology') || s.includes('chemistry') || s.includes('physics');
    }

    function practicalFeeFor(qualification, board, subjectName, item) {
        // Per-subject fee set by admin on /admin/subjects-fees.
        // item.practical_endorsement_fee is null when not configured.
        if (item && item.practical_endorsement_fee !== null && item.practical_endorsement_fee !== undefined) {
            return Number(item.practical_endorsement_fee);
        }
        return null;
    }

    function entryTypeLabel(type) {
        return ({written:'Written examination',written_practical:'Written + Practical',practical_only:'Practical only'})[type] || 'Written examination';
    }
    function calculateItemPrice(item) {
        const base=Number(item.amount), practical=Number(item.practical_endorsement_fee||0);
        let total=item.entryType==='practical_only'?practical:base;
        if(item.entryType==='written_practical') total=base+practical;
        if(item.entryType==='written' && item.nea==='Buy Practical') total+=practical;
        if(item.entryType==='written' && item.nea==="Frobel's NEA") total+=Number(item.nea_fee||0);
        if(item.mockExam) {
            const fee=mockExamFeeFor(item.qualification);
            if(fee===null) return null;
            total+=fee;
        }
        return Number.isFinite(total)&&total>0?total:null;
    }

    function renderBasket() {
        basket.forEach(item => { item.entryType = item.entryType || 'written'; });
        basketItems.innerHTML = '';
        if (!basket.length) {
            basketItems.innerHTML = '<div class="lec-basket-empty"><i class="fas fa-shopping-basket"></i>Your basket is empty.<br>Choose an exam and select Add to basket.</div>';
        }
        basket.forEach((item, index) => {
            const calculatedPrice = calculateItemPrice(item);
            const priceText = calculatedPrice === null ? 'Price TBC' : money(calculatedPrice);
            const neaFeeValue = item.nea_fee !== null && Number(item.nea_fee) > 0 ? Number(item.nea_fee) : null;
            const pracFeeValue = item.practical_endorsement_fee !== null && Number(item.practical_endorsement_fee) > 0 ? Number(item.practical_endorsement_fee) : null;
            const isFirstNeaSubject = basket.findIndex(candidate =>
                candidate.nea === "Frobel's NEA" &&
                candidate.board === item.board &&
                candidate.qualification === item.qualification &&
                candidate.code === item.code &&
                candidate.subject === item.subject
            ) === index;
            const isFirstPracticalSubject = basket.findIndex(candidate =>
                candidate.nea === 'Buy Practical' &&
                candidate.board === item.board &&
                candidate.qualification === item.qualification &&
                candidate.code === item.code &&
                candidate.subject === item.subject
            ) === index;
            const predictedGradesHtml = '';
            // ── Practical product label (sir's naming rule) ───────────────────
            // Only shown when entry type involves practical
            var practicalLabel = null;
            if (item.entryType === 'practical_only' || item.entryType === 'written_practical' ||
                (item.entryType === 'written' && item.nea === 'Buy Practical')) {
                var qual  = (item.qualification || '').toLowerCase();
                var board = (item.board || '').toLowerCase();
                // GCSE any board → "Practicals"
                // A-Level CIE/Cambridge → "Practicals"
                // A-Level AQA/OCR/WJEC/Pearson → "Practical Endorsement"
                if (qual.includes('gcse') || qual.includes('igcse')) {
                    practicalLabel = 'Practicals';
                } else if (board === 'cie' || board === 'cambridge' || board.includes('cambridge')) {
                    practicalLabel = 'Practicals';
                } else {
                    practicalLabel = 'Practical Endorsement';
                }
            }
            var practicalLabelHtml = practicalLabel
                ? '<div style="margin-top:4px;font-size:11px;font-weight:700;color:#1976D2;"><i class="fas fa-flask" style="margin-right:4px;font-size:10px;"></i>'+escapeBasketText(practicalLabel)+'</div>'
                : '';

            const card = document.createElement('div');
            card.className = 'lec-basket-item';
            card.innerHTML = '<span class="lec-item-price">'+priceText+'</span>'+
                '<h4>'+escapeBasketText(item.qualification)+' '+escapeBasketText(item.subject)+'</h4>'+
                '<div class="lec-item-meta">'+escapeBasketText(item.board)+' · '+escapeBasketText(item.code)+(item.optionCode?' · Option: '+escapeBasketText(item.optionCode):'')+(item.historyPaper2?' · Paper 2: '+escapeBasketText(item.historyPaper2.split(':')[0]):'')+'</div>'+
                practicalLabelHtml+
                predictedGradesHtml+
                '<button type="button" class="lec-remove-item" data-index="'+index+'" aria-label="Remove item"><i class="fas fa-trash-alt"></i></button>';
            basketItems.appendChild(card);
        });

        const count = basket.length;
        document.getElementById('lecBasketCount').textContent = count + (count === 1 ? ' subject' : ' subjects');
        document.getElementById('lecBasketTotalLabel').textContent = 'Total (' + count + (count === 1 ? ' subject)' : ' subjects)');

        // Result sheet section: visible when any basket item has Carry Forward NEA
        const hasCarryForward = basket.some(item => item.nea === 'Carry Forward');
        document.getElementById('resultSheetSection').style.display = hasCarryForward ? 'flex' : 'none';
        document.getElementById('resultSheetEmailRow').style.display  = hasCarryForward ? 'block' : 'none';
        if (!hasCarryForward) {
            const emailConfirm = document.getElementById('resultSheetEmailConfirm');
            if (emailConfirm) emailConfirm.checked = false;
        }

        rebuildBasketTotal();
        rebuildBasketInputs();
    }

    function rebuildBasketTotal() {
        const count = basket.length;
        const hasUnknownBase    = basket.some(item => item.entryType !== 'practical_only' && (item.amount === null || !Number.isFinite(Number(item.amount)) || Number(item.amount) <= 0));
        const hasUnknownNea     = basket.some(item => item.nea === "Frobel's NEA" && (item.nea_fee === null || Number(item.nea_fee) <= 0));
        const hasMockTBC        = basket.some(item => item.mockExam && mockExamFeeFor(item.qualification) === null);
        const hasPracticalTBC   = basket.some(item => item.entryType === 'written' && item.nea === 'Buy Practical' && (item.practical_endorsement_fee === null || Number(item.practical_endorsement_fee) <= 0));
        const chargedNeaSubjects = new Set();
        const knownTotal = basket.reduce((sum, item) => {
            let t = item.entryType === 'practical_only' ? Number(item.practical_endorsement_fee || 0) : (item.amount === null ? 0 : Number(item.amount));
            if (item.entryType === 'written_practical') t += Number(item.practical_endorsement_fee || 0);
            if (item.nea === "Frobel's NEA" && item.nea_fee !== null && Number(item.nea_fee) > 0) {
                const neaSubjectKey = [item.board, item.qualification, item.code, item.subject].join('|');
                if (!chargedNeaSubjects.has(neaSubjectKey)) {
                    chargedNeaSubjects.add(neaSubjectKey);
                    t += Number(item.nea_fee);
                }
            }
            if (item.entryType === 'written' && item.nea === 'Buy Practical' && item.practical_endorsement_fee !== null && Number(item.practical_endorsement_fee) > 0) {
                const practicalSubjectKey = [item.board, item.qualification, item.code, item.subject].join('|');
                if (!chargedNeaSubjects.has(practicalSubjectKey)) {
                    chargedNeaSubjects.add(practicalSubjectKey);
                    t += Number(item.practical_endorsement_fee);
                }
            }
            if (item.mockExam) { const f = mockExamFeeFor(item.qualification); if (f !== null) t += f; }
            return sum + t;
        }, 0);
        let totalText = money(knownTotal);
        if (hasUnknownBase)       totalText = 'Price TBC';
        else if (hasMockTBC)      totalText += ' + mock TBC';
        else if (hasPracticalTBC) totalText += ' + practical TBC';
        else if (hasUnknownNea)   totalText += ' + NEA fee TBC';
        document.getElementById('lecBasketTotal').textContent = count ? totalText : '£0.00';
        //  Flat once-per-candidate predicted grades fee (Step 1 card) 
        const predFlatYes = document.getElementById('predFlatYes');
        if (predFlatYes && predFlatYes.checked && count > 0) {
            const flatFee = 150.00;
            if (!hasUnknownBase) {
                const grand = knownTotal + flatFee;
                totalText = '£' + grand.toLocaleString('en-GB',{minimumFractionDigits:2,maximumFractionDigits:2}) + ' (incl. Predicted Grades £' + flatFee.toFixed(2) + ')';
            } else {
                totalText = totalText + ' + Predicted Grades £' + flatFee.toFixed(2);
            }
            document.getElementById('lecBasketTotal').textContent = totalText;
        }
        // Keep the Step 3 registration summary total in sync
        const reviewTotalEl = document.getElementById('lecReviewTotal');
        if (reviewTotalEl) reviewTotalEl.textContent = document.getElementById('lecBasketTotal').textContent;
    }
    window.rebuildBasketTotal = rebuildBasketTotal;
    window.lecRenderBasket = renderBasket; // used by the save/resume draft facility
    // Expose fee helpers for the Step 3 review basket charge breakdown
    window.lecMockExamFeeFor        = mockExamFeeFor;
    window.lecPracticalFeeFor       = (qual, board, subj, item) => practicalFeeFor(qual, board, subj, item);
    window.lecPredictedGradesFeeFor = predictedGradesFeeFor;

    function rebuildBasketInputs() {
        basketInputs.innerHTML = '';
        basket.forEach(item => {
            [['examBoard[]',item.board],['courseType[]',item.qualification],['subjectName[]',item.subject],
             ['subjectCode[]',item.code,'subject-code'],['optionCode[]',item.optionCode??''],
             ['historyPaper2[]',item.historyPaper2??''],['tire[]',item.tier],['nea[]',item.nea],
             ['nea_type_input[]', item.nea_type ?? 'N/A'],['entry_type[]',item.entryType]
            ].forEach(([name, value, className]) => {
                const input = document.createElement('input');
                input.type = 'hidden'; input.name = name; input.value = value;
                if (className) input.className = className;
                basketInputs.appendChild(input);
            });
            const mockInput = document.createElement('input');
            mockInput.type = 'hidden'; mockInput.name = 'mock_exam_addon[]'; mockInput.value = item.mockExam ? '1' : '0';
            basketInputs.appendChild(mockInput);
        });
    }

    document.getElementById('lecAddToBasket').addEventListener('click', function () {
        const selected = getSelectedDetails();
        if (!selected) { Swal.fire({icon:'warning',title:'Choose an exam',text:'Please select a qualification, exam board and subject first.'}); return; }
        const currentOptionCode = optionCodeWrapper && optionCodeWrapper.style.display !== 'none' ? (optionCodeSelect?.value || null) : null;
        if (optionCodeWrapper && optionCodeWrapper.style.display !== 'none' && !currentOptionCode) { optionCodeSelect.focus(); return; }
        if (basket.some(item => item.board===selected.board && item.qualification===selected.qualification && item.subject===selected.subject && item.optionCode===currentOptionCode)) {
            Swal.fire({icon:'info',title:'Already in basket',text:'This subject has already been added.'}); return;
        }
        const currentHistoryPaper2 = historyPaper2Wrapper && historyPaper2Wrapper.style.display !== 'none' ? (historyPaper2Select?.value || null) : null;
        if (historyPaper2Wrapper && historyPaper2Wrapper.style.display !== 'none' && !currentHistoryPaper2) { historyPaper2Select.focus(); return; }
        const entryType = document.querySelector('input[name="lecEntryType"]:checked')?.value || 'written';
        const practicalFee = Number(selected.practical_endorsement_fee ?? 0);
        const practicalAvailable = selected.nea_type === 'Practical' && Number.isFinite(practicalFee) && practicalFee > 0;
        if (['written_practical','practical_only'].includes(entryType) && !practicalAvailable) {
            Swal.fire({icon:'warning',title:'Entry type unavailable',text:'Practical Endorsement is not configured for this subject.'}); return;
        }
        if (selected.has_tier === true && !document.querySelector('input[name="lecTier"]:checked')) {
            Swal.fire({icon:'warning',title:'Tier required',text:'Please select Foundation tier or Higher tier.'}); return;
        }
        let nea = document.querySelector('input[name="lecNea"]:checked')?.value || 'N/A';
        if (entryType === 'written_practical' || entryType === 'practical_only') nea = 'Buy Practical';
        if (selected.nea_type === 'Practical' && entryType === 'written' && !['N/A','Carry Forward','Buy Practical'].includes(nea)) {
            Swal.fire({icon:'warning',title:'Invalid endorsement option',text:'Please choose a valid Practical Endorsement option.'}); return;
        }
        if (['Coursework','Speaking'].includes(selected.nea_type) && !['N/A','Carry Forward',"Frobel's NEA"].includes(nea)) {
            Swal.fire({icon:'warning',title:'Invalid NEA option',text:'Please select a valid NEA option.'}); return;
        }
        if (nea === "Frobel's NEA" && !(Number(selected.nea_fee) > 0)) {
            Swal.fire({icon:'warning',title:'Fee unavailable',text:"Frobel's NEA fee is not configured."}); return;
        }
        basket.push({...selected,amount:Number(selected.amount),optionCode:currentOptionCode,historyPaper2:currentHistoryPaper2,
            tier:document.querySelector('input[name="lecTier"]:checked')?.value || 'N/A',nea,
            nea_type:selected.nea_type || 'N/A',entryType,mockExam:document.getElementById('lecMockExam').checked});
        renderBasket();
        loadSessionOptions();
        document.querySelectorAll('input[name="lecTier"]').forEach(r=>r.checked=false);
        document.querySelector('input[name="lecNea"][value="N/A"]').checked=true;
        document.getElementById('lecMockExam').checked=false;
        document.querySelector('input[name="lecEntryType"][value="written"]').checked=true;
        historyPaper2Wrapper.style.display='none';
        resetSelect(historyPaper2Select,'Select Paper 2');
        // Hide preview after adding to basket
        const previewEl = document.getElementById('lecSelectionPreview');
        if (previewEl) previewEl.style.display = 'none';
        updateSelectedSubject();
        Swal.fire({toast:true,position:'top-end',icon:'success',title:'Added to basket',showConfirmButton:false,timer:1200});
    });

    basketItems.addEventListener('click', function (event) {
        const button = event.target.closest('.lec-remove-item');
        if (!button) return;
        basket.splice(Number(button.dataset.index), 1);
        renderBasket();
    });

    // The "Continue to registration" button is commented out in the markup 
    // guard against null so the rest of this script (toggles, terms modal,
    // postcode lookup, submit validation) still initialises.
    const lecContinueBtn = document.getElementById('lecContinueRegistration');
    if (lecContinueBtn) {
        lecContinueBtn.addEventListener('click', function () {
            if (!basket.length) { Swal.fire({ icon:'warning', title:'Your basket is empty', text:'Add at least one exam before continuing.', confirmButtonColor:'#1e60a7' }); return; }
            document.getElementById('candidate-details').scrollIntoView({ behavior:'smooth', block:'start' });
            // Also trigger step navigation
            document.getElementById('nextToStep2').click();
        });
    }

    renderBasket();

    // Additional documents functionality
    const addButton = document.getElementById('addDoc');
    const container = document.getElementById('additionalDocsContainer');

    function createDocumentRow(showRemoveButton = true) {
        const newInputGroup = document.createElement('div');
        newInputGroup.className = 'input-group mb-2';
        newInputGroup.style.cssText = 'display:flex;align-items:center;';
        let removeButtonHtml = '';
        if (showRemoveButton) {
            removeButtonHtml = `<button class="btn btn-danger remove-doc" type="button" style="margin-left:10px;padding:10px 14px;font-size:12px;border:none;border-radius:6px;"><i class="fas fa-trash" style="margin-right:4px;"></i>Remove</button>`;
        }
        newInputGroup.innerHTML = `<input type="file" class="lec-input" name="additional_docs[]" accept=".pdf,.jpg,.jpeg,.png" style="flex-grow:1;">${removeButtonHtml}`;
        return newInputGroup;
    }
    container.appendChild(createDocumentRow(false));
    addButton.addEventListener('click', function() { container.appendChild(createDocumentRow(true)); });
    container.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-doc') || e.target.closest('.remove-doc')) {
            const inputGroup = e.target.closest('.input-group');
            if (inputGroup && container.querySelectorAll('.input-group').length > 1) inputGroup.remove();
        }
    });

    // Toggle access arrangement explanation + conditional supporting-docs upload
    window.toggleExplanation = function() {
        const val = document.getElementById('accessArrangement').value;
        const area = document.getElementById('explanationArea');
        area.style.display = val === 'yes' ? 'block' : 'none';
        // Conditional supporting document upload (Step 3) 
        // show/hide whenever the dropdown changes so it stays in sync.
        const docsRow = document.getElementById('supportingDocumentsRow');
        if (docsRow) {
            docsRow.style.display = val === 'yes' ? 'flex' : 'none';
            // Clear files if hidden so they are not accidentally submitted
            if (val !== 'yes') {
                const input = document.getElementById('supportingDocuments');
                if (input) input.value = '';
            }
        }
    };

    //  Predicted Grades & UCAS Reference (Step 1 flat-fee card) 
    const PREDICTED_FLAT_FEE = 150.00;
    function onPredictedGradesFlatChange() {
        const isYes = document.getElementById('predFlatYes')?.checked;
        const flatInput = document.getElementById('predictedGradesFlatInput');
        const feeDisplay = document.getElementById('predFlatFeeDisplay');
        const yesLabel = document.getElementById('predFlatYesLabel');
        const noLabel  = document.getElementById('predFlatNoLabel');
        if (flatInput)  flatInput.value = isYes ? '1' : '0';
        if (feeDisplay) feeDisplay.style.display = isYes ? 'inline-flex' : 'none';
        if (yesLabel)   yesLabel.style.background = isYes ? '#1976D2' : '#fff',
                        yesLabel.style.color       = isYes ? '#fff'    : '#0d47a1',
                        yesLabel.style.borderColor = isYes ? '#1976D2' : '#1976D2';
        if (noLabel)    noLabel.style.background  = !isYes ? '#f1f5f9' : '#fff',
                        noLabel.style.color        = !isYes ? '#374766' : '#546e7a',
                        noLabel.style.borderColor  = !isYes ? '#90a4ae' : '#b0bec5';
        if (typeof window.rebuildBasketTotal === 'function') window.rebuildBasketTotal();
    }
    // Attach listeners
    ['predFlatYes','predFlatNo'].forEach(function(id) {
        var el = document.getElementById(id);
        if (el) el.addEventListener('change', onPredictedGradesFlatChange);
    });
    // Run once on load to set initial visual state
    onPredictedGradesFlatChange();

    //  Offline / Online payment method toggle 
    window.togglePaymentMethod = function() {
        const isOffline = document.getElementById('payOffline')?.checked;
        const panel     = document.getElementById('offlineBankPanel');
        const input     = document.getElementById('offlinePaymentInput');
        const btn       = document.getElementById('submitButton');
        const onLabel   = document.getElementById('payOnlineLabel');
        const offLabel  = document.getElementById('payOfflineLabel');
        const sigWrap   = document.getElementById('sigWrap');
        const sigSec    = document.getElementById('signatureDisabledMsg');

        // Sync hidden input
        if (input) input.value = isOffline ? '1' : '0';

        // Show / hide bank panel
        if (panel) panel.style.display = isOffline ? 'block' : 'none';

        // Update radio label borders
        if (onLabel)  onLabel.style.borderColor  = isOffline ? '#d0d8e4' : 'var(--lec-brand,#F87A14)';
        if (onLabel)  onLabel.style.background   = isOffline ? '#fafbfc' : 'color-mix(in srgb,var(--lec-brand,#F87A14) 6%,white)';
        if (offLabel) offLabel.style.borderColor = isOffline ? '#16a34a' : '#d0d8e4';
        if (offLabel) offLabel.style.background  = isOffline ? '#e8f7ee' : '#fafbfc';

        // Offline: hide signature section (not required)
        // Online: show it normally
        const sigSection = document.querySelector('.lec-sig-wrap');
        const sigParent  = document.getElementById('sigWrap')?.closest('.lec-field-group');
        if (sigSection) sigSection.style.opacity = isOffline ? '0.4' : '1';

        // Update button label
        if (btn) btn.innerHTML = isOffline
            ? '<i class="fas fa-file-invoice"></i> Submit &amp; Generate Invoice'
            : '<i class="fas fa-lock"></i> Continue to Secure Checkout';

        // Refresh whether the submit button should be visible
        if (typeof window.refreshSubmitButtonVisibility === 'function') {
            window.refreshSubmitButtonVisibility();
        }
    };

    // Toggle UCI box for "Previously taken UK exams?"
    window.toggleUciBox = function() {
        const val = document.getElementById('prevUkExams').value;
        const box = document.getElementById('uciBox');
        box.style.display = val === 'yes' ? 'block' : 'none';
        if (val !== 'yes') {
            const uci = document.getElementById('uciNumber');
            if (uci) uci.value = '';
        }
    };

    // Postcode lookup  uses postcodes.io to validate + ideal-postcodes demo for address list
    let addressTimer = null;
    let lookupVersion = 0;
    let addressOptions = [];
    const addressSelectDefault = '<option value="">Select your address…</option>';
    window.postcodeChanged = function() {
        clearTimeout(addressTimer);
        lookupVersion++;
        const status = document.getElementById('addressStatus');
        const select = document.getElementById('addressSelect');
        if (status) status.textContent = '';
        if (select) { select.style.display = 'none'; select.innerHTML = addressSelectDefault; }
        addressOptions = [];
        const pc = document.getElementById('postcode').value.trim();
        if (/^[A-Z]{1,2}\d[A-Z\d]?\s*\d[A-Z]{2}$/i.test(pc)) {
            addressTimer = setTimeout(window.lookupAddress, 600);
        }
    };
    window.lookupAddress = async function() {
        clearTimeout(addressTimer);
        const pcInput = document.getElementById('postcode');
        const status  = document.getElementById('addressStatus');
        const select  = document.getElementById('addressSelect');
        if (!pcInput) return;
        const pc = pcInput.value.trim().toUpperCase().replace(/\s+/g, '');
        if (!pc) { if (status) status.textContent = 'Please enter a postcode first.'; return; }
        const v = ++lookupVersion;
        if (status) status.textContent = 'Finding addresses…';
        try {
            // Step 1: validate postcode and get canonical format via postcodes.io (free, no key)
            const validateRes = await fetch('https://api.postcodes.io/postcodes/' + encodeURIComponent(pc));
            if (v !== lookupVersion) return;
            const validateData = await validateRes.json();
            if (!validateRes.ok || !validateData.result) {
                if (status) status.textContent = 'Postcode not found. Please check and try again.';
                return;
            }
            const canonicalPc = validateData.result.postcode;
            pcInput.value = canonicalPc;

            // Step 2: fetch individual addresses via ideal-postcodes demo key
            const addrRes  = await fetch(
                'https://api.ideal-postcodes.co.uk/v1/postcodes/' + encodeURIComponent(canonicalPc.replace(/\s/g,'')) +
                '?api_key=iddqd'
            );
            if (v !== lookupVersion) return;
            const addrData = await addrRes.json();

            addressOptions = [];
            if (addrRes.ok && addrData.result && addrData.result.length > 0) {
                addrData.result.forEach(function(addr) {
                    const parts = [addr.line_1, addr.line_2, addr.line_3, addr.post_town].filter(Boolean);
                    addressOptions.push({
                        line1    : addr.line_1    || '',
                        town     : addr.post_town || validateData.result.admin_district || '',
                        postcode : canonicalPc,
                        label    : parts.join(', '),
                    });
                });
                if (status) status.textContent = addressOptions.length + ' address' + (addressOptions.length !== 1 ? 'es' : '') + ' found. Select yours below.';
            } else {
                // Fallback: individual addresses not available  show area-level result
                const r    = validateData.result;
                const town = r.admin_district || r.admin_ward || r.region || '';
                addressOptions.push({
                    line1    : '',
                    town     : town,
                    postcode : canonicalPc,
                    label    : canonicalPc + (town ? '  ' + town : ''),
                });
                if (status) status.textContent = 'Postcode validated. Select below or enter your address manually.';
            }

            if (select) {
                select.innerHTML = addressSelectDefault;
                addressOptions.forEach(function(opt, i) {
                    const o = document.createElement('option');
                    o.value = String(i);
                    o.textContent = opt.label;
                    select.appendChild(o);
                });
                select.style.display = addressOptions.length ? 'block' : 'none';
            }
        } catch (e) {
            if (v === lookupVersion && status) status.textContent = 'Address lookup unavailable. Please enter your address manually.';
        }
    };
    window.selectAddress = function() {
        const select    = document.getElementById('addressSelect');
        const line1     = document.getElementById('addressLine1');
        const townInput = document.getElementById('addressLine2');
        if (!select) return;
        const opt = addressOptions[Number(select.value)];
        if (!opt) return;
        if (line1     && opt.line1) line1.value     = opt.line1;
        if (townInput && opt.town)  townInput.value = opt.town;
    };

    // Terms modal
    let scrollPosition = 0;
    window.openTermsModal = function(event) {
        event.preventDefault();
        scrollPosition = window.scrollY;
        document.body.style.position = 'fixed';
        document.body.style.top = `-${scrollPosition}px`;
        document.body.style.width = '100%';
        document.getElementById('termsModal').style.display = 'block';
    };
    window.closeTermsModal = function() {
        document.getElementById('termsModal').style.display = 'none';
        document.body.style.position = '';
        document.body.style.top = '';
        window.scrollTo(0, scrollPosition);
    };

    // Email validation on input
    function validateEmail() {
        const emailInput = document.getElementById('email');
        const emailError = document.getElementById('emailError');
        const emailValue = emailInput.value.trim();
        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (emailValue === '') { emailError.textContent = 'Email is required'; emailError.style.display = 'block'; emailInput.style.borderColor = 'red'; }
        else if (!emailValue.includes('@')) { emailError.textContent = 'Email must contain @ symbol'; emailError.style.display = 'block'; emailInput.style.borderColor = 'red'; }
        else if (!emailPattern.test(emailValue)) { emailError.textContent = 'Please enter a valid email address'; emailError.style.display = 'block'; emailInput.style.borderColor = 'red'; }
        else { emailError.style.display = 'none'; emailInput.style.borderColor = ''; }
    }
    $('#email').on('input', validateEmail);

    //  Main submit handler 
    $('.submitNow').on('click', function(e) {
        e.preventDefault();
        const form               = document.getElementById('examForm');
        const accessArrangement  = $('#accessArrangement').val();
        const supportingDocuments= $('#supportingDocuments')[0].files;
        const emailInput         = document.getElementById('email');
        const contactNumberInput = document.getElementById('contactNumber');
        const emailError         = document.getElementById('emailError');
        const termsCheckbox      = document.getElementById('termsCheckbox');
        const signatureInput     = document.getElementById('signature');
        const canvas             = document.getElementById('signatureCanvas');
        const allMissingValidations = [];

        emailInput.style.borderColor = '';
        contactNumberInput.style.borderColor = '';
        emailError.style.display = 'none';

        // Result sheet gate for Practical Carry-Forward (Doc 2 §3)
        // Result sheet reminder for Carry Forward  soft reminder only, no blocking
        const hasCarryForward = (window.basket || []).some(item => item.nea === 'Carry Forward');
        if (hasCarryForward) {
            const resultFiles  = document.getElementById('resultSheets')?.files;
            const emailConfirm = document.getElementById('resultSheetEmailConfirm');
            const hasFiles     = resultFiles && resultFiles.length > 0;
            if (!hasFiles && !emailConfirm?.checked) {
                // Show a non-blocking toast reminder  form still submits
                Swal.fire({
                    icon: 'info',
                    title: 'Reminder',
                    text: 'You selected Carry Forward. Please email your previous result sheet(s) to the Exams Team after submitting.',
                    confirmButtonColor: '#F87A14',
                    confirmButtonText: 'OK, continue'
                });
                // Do NOT return  let the form proceed
            }
        }

        // Session
        const sessionInput = document.getElementById('session');
        if (sessionInput && (!sessionInput.value || sessionInput.value.trim() === '')) {
            sessionInput.style.borderColor = 'red';
            allMissingValidations.push('Session');
        }
        // Personal details
        const surnameInput    = document.getElementById('surname');
        const firstNameInput  = document.getElementById('firstName');
        const dobInput        = document.getElementById('dob');
        const genderInput     = document.getElementById('gender');
        [surnameInput,firstNameInput,dobInput,genderInput].forEach(i => i.style.borderColor = '');
        if (!surnameInput.value.trim())   { surnameInput.style.borderColor   = 'red'; allMissingValidations.push('Surname'); }
        if (!firstNameInput.value.trim()) { firstNameInput.style.borderColor = 'red'; allMissingValidations.push('First Name'); }
        if (!dobInput.value)              { dobInput.style.borderColor       = 'red'; allMissingValidations.push('Date of Birth'); }
        if (!genderInput.value)           { genderInput.style.borderColor    = 'red'; allMissingValidations.push('Gender'); }
        // Email
        const emailValue = emailInput.value.trim();
        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailValue) { emailInput.style.borderColor='red'; emailError.textContent='Email is required'; emailError.style.display='block'; if(!allMissingValidations.includes('Email Address')) allMissingValidations.push('Email Address'); }
        else if (!emailValue.includes('@')) { emailInput.style.borderColor='red'; emailError.textContent='Email must contain @ symbol'; emailError.style.display='block'; if(!allMissingValidations.includes('Email Address')) allMissingValidations.push('Email Address'); }
        else if (!emailPattern.test(emailValue)) { emailInput.style.borderColor='red'; emailError.textContent='Please enter a valid email address'; emailError.style.display='block'; if(!allMissingValidations.includes('Email Address')) allMissingValidations.push('Email Address'); }
        // Contact number
        if (!contactNumberInput.value.trim()) { contactNumberInput.style.borderColor='red'; if(!allMissingValidations.includes('Contact Number')) allMissingValidations.push('Contact Number'); }
        // Basket
        if (basket.length === 0) allMissingValidations.push('At least one exam subject');
        // Determine payment mode  offline bypasses photo/ID and signature requirements
        const isOfflinePayment = document.getElementById('payOffline')?.checked;
        // Mandatory photo + ID (required for online payment; optional for offline since invoice is sent unpaid)
        if (!isOfflinePayment) {
            const photoFiles = document.getElementById('photo')?.files;
            if (!photoFiles || photoFiles.length === 0) allMissingValidations.push('Passport-style Photo (required)');
            const idFiles = document.getElementById('idDocument')?.files;
            if (!idFiles || idFiles.length === 0) allMissingValidations.push('ID Document (required)');
        }
        // Subject codes
        let hasEmptySubjectCode = false;
        document.querySelectorAll('.subject-code').forEach(input => { input.style.borderColor=''; if(!input.value.trim()){input.style.borderColor='red';hasEmptySubjectCode=true;} });
        if (hasEmptySubjectCode && !allMissingValidations.includes('Subject Code(s)')) allMissingValidations.push('Subject Code(s)');
        // Supporting docs
        if (accessArrangement === 'yes' && supportingDocuments.length === 0 && !allMissingValidations.includes('Supporting Documents (required for Access Arrangement)')) allMissingValidations.push('Supporting Documents (required for Access Arrangement)');
        // File types + size limits (client-side pre-check  server validates again)
        const MAX_PHOTO_BYTES = 5 * 1024 * 1024;   // 5 MB
        const MAX_DOC_BYTES   = 10 * 1024 * 1024;  // 10 MB
        const allowedTypes    = ['application/pdf','image/png','image/jpeg','image/jpg'];
        const photoFile = document.getElementById('photo')?.files[0];
        const idDocFile = document.getElementById('idDocument')?.files[0];
        if (!isOfflinePayment) {
            if (photoFile) {
                if (!['image/png','image/jpeg','image/jpg'].includes(photoFile.type)) allMissingValidations.push('Photo must be JPG or PNG');
                else if (photoFile.size > MAX_PHOTO_BYTES) allMissingValidations.push('Photo must be under 5 MB');
            }
            if (idDocFile) {
                if (!allowedTypes.includes(idDocFile.type)) allMissingValidations.push('ID Document must be PDF, JPG or PNG');
                else if (idDocFile.size > MAX_DOC_BYTES) allMissingValidations.push('ID Document must be under 10 MB');
            }
        } else {
            // Offline: still validate files if provided, just don't require them
            if (photoFile && photoFile.size > MAX_PHOTO_BYTES) allMissingValidations.push('Photo must be under 5 MB');
            if (idDocFile && idDocFile.size > MAX_DOC_BYTES) allMissingValidations.push('ID Document must be under 10 MB');
        }
        // Payment slip (offline only)  optional but validate if provided
        if (isOfflinePayment) {
            const slipFile = document.getElementById('paymentSlip')?.files[0];
            if (slipFile) {
                if (!allowedTypes.includes(slipFile.type)) allMissingValidations.push('Payment slip must be PDF, JPG or PNG');
                else if (slipFile.size > MAX_DOC_BYTES) allMissingValidations.push('Payment slip must be under 10 MB');
            }
        }
        if (supportingDocuments.length > 0) {
            for (let i = 0; i < supportingDocuments.length; i++) {
                if (!allowedTypes.includes(supportingDocuments[i].type)) { allMissingValidations.push('Supporting Documents must be PDF, JPG or PNG'); break; }
                if (supportingDocuments[i].size > MAX_DOC_BYTES) { allMissingValidations.push('Each Supporting Document must be under 10 MB'); break; }
            }
        }
        const resultSheetFiles = document.getElementById('resultSheets')?.files;
        if (resultSheetFiles && resultSheetFiles.length > 0) {
            for (let i = 0; i < resultSheetFiles.length; i++) {
                if (!allowedTypes.includes(resultSheetFiles[i].type)) { allMissingValidations.push('Result Sheets must be PDF, JPG or PNG'); break; }
                if (resultSheetFiles[i].size > MAX_DOC_BYTES) { allMissingValidations.push('Each Result Sheet must be under 10 MB'); break; }
            }
        }
        // Terms
        if (!termsCheckbox || !termsCheckbox.checked) { if(!allMissingValidations.includes('Terms and Conditions Agreement')) allMissingValidations.push('Terms and Conditions Agreement'); }
        // Candidate details confirmation
        const confirmDetailsCheckbox = document.getElementById('confirmDetailsCheckbox');
        if (!confirmDetailsCheckbox || !confirmDetailsCheckbox.checked) { if(!allMissingValidations.includes('Candidate Details Confirmation')) allMissingValidations.push('Candidate Details Confirmation'); }
        // Signature (not required for offline payment)
        if (!isOfflinePayment) {
            const signatureValue  = signatureInput ? signatureInput.value : '';
            const isEmptySignature = !signatureValue || signatureValue.trim()==='' || !signatureValue.startsWith('data:image');
            if (isEmptySignature && !allMissingValidations.includes('Signature')) allMissingValidations.push('Signature');
        }

        if (allMissingValidations.length > 0) {
            Swal.fire({
                icon:'error', title:'Validation Pending',
                html:'<div style="text-align:left;padding:10px;"><strong>Please complete the following:</strong><br><br><ol style="padding-left:20px;">'+
                     allMissingValidations.map(item=>`<li style="margin-bottom:8px;">${item}</li>`).join('')+
                     '</ol><br><strong style="color:#e74c3c;">All validations must be completed before submitting.</strong></div>',
                confirmButtonColor:'#57afbfd6', confirmButtonText:'OK', width:'600px'
            });
            const firstError = document.querySelector('input[style*="border-color: red"], select[style*="border-color: red"]');
            if (firstError) firstError.scrollIntoView({ behavior:'smooth', block:'center' });
            return;
        }
        submitForm(form);
    });

    //  Full form reset after successful submission 
    // Clears all fields, empties the basket, resets signature, goes back to Step 1.
    // Called after Stripe redirect (before leaving) and after offline modal dismiss.
    function lecResetForm() {
        try {
            // 1. Clear localStorage draft
            window.lecClearDraft();

            // 2. Empty the basket array and re-render it
            if (window.basket) {
                window.basket.length = 0;
                if (typeof window.lecRenderBasket === 'function') window.lecRenderBasket();
            }

            // 3. Reset all form inputs, selects, textareas and checkboxes
            var form = document.getElementById('examForm');
            if (form) form.reset();

            // 4. Clear basket hidden inputs
            var basketInputs = document.getElementById('lecBasketInputs');
            if (basketInputs) basketInputs.innerHTML = '';

            // 5. Clear signature canvas
            var canvas = document.getElementById('signatureCanvas');
            if (canvas) {
                var ctx = canvas.getContext('2d');
                if (ctx) ctx.clearRect(0, 0, canvas.width, canvas.height);
            }
            var sigInput = document.getElementById('signature');
            if (sigInput) sigInput.value = '';

            // 6. Lock signature back (terms unchecked)
            var sigWrap = document.getElementById('sigWrap');
            if (sigWrap) { sigWrap.classList.add('disabled'); sigWrap.style.opacity = ''; }
            var clearSigBtn = document.getElementById('clearSignature');
            if (clearSigBtn) clearSigBtn.disabled = true;
            var sigMsg = document.getElementById('signatureDisabledMsg');
            if (sigMsg) sigMsg.style.display = '';

            // 7. Hide offline bank panel + reset payment method to online
            var offlinePanel = document.getElementById('offlineBankPanel');
            if (offlinePanel) offlinePanel.style.display = 'none';
            var offlineInput = document.getElementById('offlinePaymentInput');
            if (offlineInput) offlineInput.value = '0';

            // 8. Hide draft banner
            var banner = document.getElementById('lecDraftBanner');
            if (banner) banner.style.display = 'none';

            // 9. Hide supporting docs row
            var docsRow = document.getElementById('supportingDocumentsRow');
            if (docsRow) docsRow.style.display = 'none';

            // 10. Hide result sheet section
            var rsSection = document.getElementById('resultSheetSection');
            if (rsSection) rsSection.style.display = 'none';
            var rsEmail = document.getElementById('resultSheetEmailRow');
            if (rsEmail) rsEmail.style.display = 'none';

            // 11. Reset dropdowns to disabled state
            var boardSel = document.getElementById('lecBoard');
            var qualSel  = document.getElementById('lecQualification');
            var subjSel  = document.getElementById('lecSubject');
            if (boardSel) boardSel.disabled = false;
            if (qualSel)  qualSel.disabled  = true;
            if (subjSel)  subjSel.disabled  = true;

            // 12. Go back to Step 1
            if (typeof window.lecSetStep === 'function') window.lecSetStep(1);

            // 13. Hide submit button (re-hidden until terms accepted again)
            var submitBtn = document.getElementById('submitButton');
            if (submitBtn) submitBtn.style.display = 'none';

        } catch (e) {
            // Silent fail  reset is best-effort
        }
    }

    function submitForm(form) {
        Swal.fire({ title:'Please Wait', text:'Form is submitting...', allowOutsideClick:false, allowEscapeKey:false, didOpen:()=>{ Swal.showLoading(); } });
        const formData     = new FormData(form);
        const submitButton = $('.submitNow');
        submitButton.prop('disabled', true);
        $.ajax({
            url: form.action, type:'POST', data:formData, processData:false, contentType:false,
            success: function(response) {
                Swal.close();
                window.lecClearDraft(); // registration submitted  remove the saved draft

                if (response && response.checkout_url) {
                    // Reset the form before leaving for Stripe so the browser
                    // back-button does not show a pre-filled form.
                    lecResetForm();
                    window.location.assign(response.checkout_url);
                    return;
                }
                if (response && response.manual_review) {
                    var mrRef = response.registration_reference || '';
                    var mrHtml = (response.message || 'The Exams Team will contact you.');
                    if (mrRef) {
                        mrHtml = '<div style="font-size:14px;line-height:1.7;">' +
                            (response.message || 'The Exams Team will contact you.') + '<br><br>' +
                            'Your unique reference number is<br>' +
                            '<div style="font-size:22px;font-weight:800;color:#F87A14;margin:10px 0;letter-spacing:1px;">' + mrRef + '</div>' +
                            '<span style="font-size:12px;color:#8090a0;">Please keep this number for all future correspondence.</span></div>';
                    }
                    Swal.fire({ icon:'info', title:'Request received', html:mrHtml, confirmButtonColor:'#F87A14' })
                        .then(function() {
                            // Reset form after the candidate dismisses the confirmation
                            lecResetForm();
                        });
                    submitButton.prop('disabled',false); return;
                }
                Swal.fire({ icon:'error', title:'Checkout not started', text:(response&&response.message)||'The server did not return a Stripe Checkout link. No payment has been taken.', confirmButtonColor:'#F87A14' });
                submitButton.prop('disabled',false);
            },
            error: function(xhr) {
                Swal.close(); submitButton.prop('disabled',false);
                // If the registration was saved but payment could not start,
                // show the reference number prominently so the candidate can
                // quote it to the Exams Team.
                var savedRef = xhr.responseJSON && xhr.responseJSON.registration_reference;
                if (savedRef) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Registration saved  payment pending',
                        html: '<div style="text-align:left;font-size:14px;line-height:1.7;">' +
                            (xhr.responseJSON.message || 'Payment could not be started.') +
                            '<div style="text-align:center;margin-top:14px;">Your registration reference is</div>' +
                            '<div style="text-align:center;font-size:22px;font-weight:800;color:#F87A14;margin:10px 0;letter-spacing:1px;">' + savedRef + '</div>' +
                            '<div style="text-align:center;font-size:12px;color:#8090a0;">Please keep this number for all future correspondence.</div></div>',
                        confirmButtonColor: '#F87A14', confirmButtonText: 'OK', width: '560px'
                    });
                    return;
                }
                let errorHtml = 'An error occurred while submitting the form.';
                if (xhr.responseJSON && xhr.responseJSON.message) errorHtml = xhr.responseJSON.message;
                // Show Laravel 422 validation errors as a readable list
                if (xhr.responseJSON && xhr.responseJSON.errors && Object.keys(xhr.responseJSON.errors).length) {
                    const items = Object.values(xhr.responseJSON.errors).flat().map(t => `<li style="margin-bottom:6px;">${t}</li>`).join('');
                    errorHtml = `<div style="text-align:left;"><strong>Please fix the following:</strong><ul style="padding-left:20px;margin-top:10px;">${items}</ul></div>`;
                }
                Swal.fire({ icon:'error', title:'Error', html:errorHtml, confirmButtonColor:'#57afbfd6', confirmButtonText:'OK' });
            }
        });
    }

    // Keep session alive
    setInterval(() => {
        fetch("{{ url('/keep-alive') }}", { method:'GET', credentials:'include' }).catch(()=>{});
    }, 1 * 60 * 1000);

    // Prevent right-click
    document.addEventListener('contextmenu', function(e) { e.preventDefault(); });
});
</script>

{{--
     SAVE & RESUME REGISTRATION (localStorage draft)
     Doc 2 §5: "Save and resume registration facility."
     Draft lives in the candidate's browser (no account needed).
     Files (photo/ID/etc.) are NOT saved  re-attached on resume.
════ --}}
<script>
document.addEventListener('DOMContentLoaded', function() {
    var DRAFT_KEY   = 'lec_registration_draft_v1';
    var MAX_DRAFT_MS = 30 * 24 * 60 * 60 * 1000; // keep drafts for 30 days
    var saveTimer   = null;

    //  Collect all form fields (excluding files, basket hidden inputs, signature) 
    function collectDraft() {
        var data   = { savedAt: Date.now(), fields: {}, checks: {}, radios: {}, basket: [] };
        var form   = document.getElementById('examForm');
        if (!form) return data;

        var panel  = document.querySelector('.lec-panel.active');
        data.step  = panel ? Number(String(panel.id).replace('step','')) || 1 : 1;
        data.basket = (window.basket || []).map(function(item) {
            return JSON.parse(JSON.stringify(item)); // plain copy
        });

        form.querySelectorAll('input[name], select[name], textarea[name]').forEach(function(el) {
            if (el.type === 'file') return;                                   // files not saved
            if (el.closest('#lecBasketInputs')) return;                       // rebuilt from basket
            if (el.name === 'signature' || el.name === '_token' || el.name === 'current_domain') return;

            if (el.type === 'checkbox') {
                data.checks[el.name + '||' + el.value] = el.checked;
            } else if (el.type === 'radio') {
                if (el.checked) data.radios[el.name] = el.value;
            } else {
                data.fields[el.name] = el.value;
            }
        });
        return data;
    }

    function saveDraft(showToast) {
        if (draftSuppressed) return; // draft already cleared after successful submit
        try {
            var data = collectDraft();
            localStorage.setItem(DRAFT_KEY, JSON.stringify(data));
            console.log('[LEC draft] saved', data.step, 'fields:', Object.keys(data.fields).length, 'basket:', data.basket.length);
            if (showToast) {
                Swal.fire({ toast:true, position:'top-end', icon:'success', title:'Registration saved',
                    text:'You can resume on this device at any time.', showConfirmButton:false, timer:2600 });
            }
        } catch (e) { console.error('[LEC draft] save failed:', e); } // storage full/blocked
    }

    function scheduleAutosave() {
        clearTimeout(saveTimer);
        saveTimer = setTimeout(function() { saveDraft(false); }, 900);
    }

    var draftSuppressed = false;
    window.lecClearDraft = function() { draftSuppressed = true; try { localStorage.removeItem(DRAFT_KEY); } catch (e) {} };

    //  Resume 
    window.lecResumeDraft = function(silent) {
        var data;
        try { data = JSON.parse(localStorage.getItem(DRAFT_KEY)); } catch (e) { data = null; }
        if (!data) return;

        var form = document.getElementById('examForm');

        // Text / select / textarea values
        Object.keys(data.fields || {}).forEach(function(name) {
            form.querySelectorAll('[name="' + name + '"]').forEach(function(el) {
                if (el.type === 'file') return;
                el.value = data.fields[name];
            });
        });
        // Checkboxes
        Object.keys(data.checks || {}).forEach(function(key) {
            var parts = key.split('||');
            form.querySelectorAll('[name="' + parts[0] + '"]').forEach(function(el) {
                if (el.value === parts[1] && el.type === 'checkbox') el.checked = !!data.checks[key];
            });
        });
        // Radios (tier/NEA selection UI)
        Object.keys(data.radios || {}).forEach(function(name) {
            var radio = form.querySelector('[name="' + name + '"][value="' + data.radios[name] + '"]');
            if (radio) radio.checked = true;
        });

        // Re-fire the conditional-UI handlers for restored selects
        ['session','accessArrangement','medicalSelect','prevUkExams'].forEach(function(id) {
            var el = document.getElementById(id);
            if (el) el.dispatchEvent(new Event('change', { bubbles: true }));
        });
        // Re-apply subject-panel conditional UI after restoring saved Entry Type / Mock Exam controls.
        ['lecEntryType', 'lecMockExam', 'lecTier', 'lecNea'].forEach(function(name) {
            var control = form.querySelector('[name="' + name + '"]');
            if (control) control.dispatchEvent(new Event('change', { bubbles: true }));
        });
        // Sync predicted grades radio state after draft restore
        if (typeof onPredictedGradesFlatChange === 'function') onPredictedGradesFlatChange();
        // Sync payment method toggle after draft restore
        if (typeof window.togglePaymentMethod === 'function') window.togglePaymentMethod();
        // Terms checkbox re-activates the signature canvas via its listener
        var terms = document.getElementById('termsCheckbox');
        if (terms) terms.dispatchEvent(new Event('change', { bubbles: true }));

        // Basket
        if (Array.isArray(data.basket) && window.basket) {
            window.basket.length = 0;
            data.basket.forEach(function(item) { window.basket.push(item); });
            if (typeof window.lecRenderBasket === 'function') window.lecRenderBasket();
        }

        // Navigate to the saved step + rebuild the review summary
        var step = Number(data.step) || 1;
        if (typeof window.lecSetStep === 'function') window.lecSetStep(step);
        if (step === 3) {
            if (typeof window.buildCandidateSummary === 'function') window.buildCandidateSummary();
            if (typeof window.buildReviewBasket  === 'function') window.buildReviewBasket();
        }

        var banner = document.getElementById('lecDraftBanner');
        if (banner) banner.style.display = 'none';

        if (!silent) {
            Swal.fire({ toast:true, position:'top-end', icon:'info', title:'Draft restored',
                text:'Please re-attach your documents before submitting.', showConfirmButton:false, timer:3000 });
        }
        console.log('[LEC draft] restored  step', step, 'basket items:', (window.basket || []).length);
    };

    window.lecDiscardDraft = function() {
        window.lecClearDraft();
        var banner = document.getElementById('lecDraftBanner');
        if (banner) banner.style.display = 'none';
    };

    //  Manual "Save & Resume Later" buttons 
    document.querySelectorAll('.lec-save-draft').forEach(function(btn) {
        btn.addEventListener('click', function() { saveDraft(true); });
    });

    //  Autosave on every change + periodically + on leave 
    var form = document.getElementById('examForm');
    if (form) form.addEventListener('input',  scheduleAutosave);
    if (form) form.addEventListener('change', scheduleAutosave);
    setInterval(function() { saveDraft(false); }, 30000);
    window.addEventListener('beforeunload', function() { saveDraft(false); });

    //  On load: AUTO-RESUME if a draft exists (no click needed) 
    // Deferred via setTimeout so the stepper + basket scripts (whose
    // DOMContentLoaded handlers register after this one) are fully
    // initialised before we call window.lecSetStep / lecRenderBasket.
    setTimeout(function() {
        try {
            var stored = localStorage.getItem(DRAFT_KEY);
            console.log('[LEC draft] on-load check  stored bytes:', stored ? stored.length : 0);
            if (stored) {
                var data = JSON.parse(stored);
                if (data && data.savedAt && (Date.now() - data.savedAt) < MAX_DRAFT_MS) {
                    // Restore immediately, silently
                    window.lecResumeDraft(true);
                    // Offer an escape hatch for candidates who want a blank form
                    Swal.fire({
                        icon:'info', title:'Registration restored',
                        text:'Your saved draft has been loaded into the form. Please re-attach your documents (photo, ID, result sheets) before submitting.',
                        showCancelButton:true, confirmButtonText:'Continue with draft',
                        cancelButtonText:'Start fresh', confirmButtonColor:'#F87A14', cancelButtonColor:'#6b7280'
                    }).then(function(result) {
                        if (!result.isConfirmed) {
                            window.lecDiscardDraft();
                            window.location.reload();
                        }
                    });
                } else if (data) {
                    localStorage.removeItem(DRAFT_KEY); // expired
                }
            }
        } catch (e) { console.error('[LEC draft] on-load failed:', e); }
    }, 150);

    // Manual banner buttons (kept for safety)
    var resumeBtn  = document.getElementById('lecResumeDraftBtn');
    var discardBtn = document.getElementById('lecDiscardDraftBtn');
    if (resumeBtn)  resumeBtn.addEventListener('click', function() { window.lecResumeDraft(false); });
    if (discardBtn) discardBtn.addEventListener('click', window.lecDiscardDraft);
});
</script>

{{--
     DOMAIN BRANDING SCRIPTS (unchanged from original)
════ --}}

{{-- brenttuitionandexamcentre start --}}
<script>
document.addEventListener('DOMContentLoaded', () => {
    const domain = 'brenttuitionandexamcentre.co.uk'; let found = false;
    try { const ref = document.referrer||window.location.href; const hostname=new URL(ref).hostname; if(hostname.includes(domain)){document.getElementById('current_domain').value=hostname;found=true;} } catch(e){}
    if (found) {
        document.querySelectorAll('.mainHeadning').forEach(h=>h.style.backgroundColor='#57afbfd6');
        document.querySelectorAll('.sessionFAS').forEach(s=>s.style.color='#57afbfd6');
    }
});
</script>
{{-- brenttuitionandexamcentre end --}}

{{-- essexexamcentre start --}}
<script>
document.addEventListener('DOMContentLoaded', () => {
    const domain = 'essexexamcentre.co.uk'; let found = false;
    try { const ref = document.referrer||window.location.href; const hostname=new URL(ref).hostname; if(hostname.includes(domain)){document.getElementById('current_domain').value=hostname;found=true;} } catch(e){}
    if (found) {
        document.querySelectorAll('.mainHeadning').forEach(h=>h.style.backgroundColor='#0070b7f0');
        document.querySelectorAll('.sessionFAS').forEach(s=>s.style.color='#0070b7');
    }
});
</script>
{{-- essexexamcentre end --}}

{{-- frobeleducation start --}}
<script>
document.addEventListener('DOMContentLoaded', () => {
    const domain = 'frobeleducation.co.uk'; let found = false;
    try { const ref = document.referrer||window.location.href; const hostname=new URL(ref).hostname; if(hostname.includes(domain)){document.getElementById('current_domain').value=hostname;found=true;} } catch(e){}
    if (found) {
        document.querySelectorAll('.mainHeadning').forEach(h=>h.style.backgroundColor='#F27810');
        document.querySelectorAll('.sessionFAS').forEach(s=>s.style.color='#F27810');
    }
});
</script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const domain = 'frobeleducation.efrobel.com'; let found = false;
    try { const ref = document.referrer||window.location.href; const hostname=new URL(ref).hostname; if(hostname.includes(domain)){document.getElementById('current_domain').value=hostname;found=true;} } catch(e){}
    if (found) {
        document.querySelectorAll('.mainHeadning').forEach(h=>h.style.backgroundColor='#F27810');
        document.querySelectorAll('.sessionFAS').forEach(s=>s.style.color='#F27810');
    }
});
</script>
{{-- frobeleducation end --}}

{{-- londonexamcentre start --}}
<script>
document.addEventListener('DOMContentLoaded', () => {
    const domain = 'londonexamcentre.co.uk'; let found = false;
    try { const ref = document.referrer||window.location.href; const hostname=new URL(ref).hostname; if(hostname.includes(domain)){document.getElementById('current_domain').value=hostname;found=true;} } catch(e){}
    if (found) {
        document.querySelectorAll('.mainHeadning').forEach(h=>h.style.backgroundColor='#2A2A70');
        document.querySelectorAll('.sessionFAS').forEach(s=>s.style.color='#2A2A70');
    }
});
</script>
{{-- londonexamcentre end --}}

{{-- camdentuitionandexamcentre start --}}
<script>
document.addEventListener('DOMContentLoaded', () => {
    const domain = 'camdentuitionandexamcentre.co.uk'; let found = false;
    try { const ref = document.referrer||window.location.href; const hostname=new URL(ref).hostname; if(hostname.includes(domain)){document.getElementById('current_domain').value=hostname;found=true;} } catch(e){}
    if (found) {
        document.querySelectorAll('.mainHeadning').forEach(h=>h.style.backgroundColor='#70A309');
        document.querySelectorAll('.sessionFAS').forEach(s=>s.style.color='#70A309');
    }
});
</script>
{{-- camdentuitionandexamcentre end --}}

{{-- croydontuitionandexamcentre start --}}
<script>
document.addEventListener('DOMContentLoaded', () => {
    const domain = 'croydontuitionandexamcentre.co.uk'; let found = false;
    try { const ref = document.referrer||window.location.href; const hostname=new URL(ref).hostname; if(hostname.includes(domain)){document.getElementById('current_domain').value=hostname;found=true;} } catch(e){}
    if (found) {
        document.querySelectorAll('.mainHeadning').forEach(h=>h.style.backgroundColor='#FD8700');
        document.querySelectorAll('.sessionFAS').forEach(s=>s.style.color='#FD8700');
    }
});
</script>
{{-- croydontuitionandexamcentre end --}}

{{-- ealingtuitionandexamcentre start --}}
<script>
document.addEventListener('DOMContentLoaded', () => {
    const domain = 'ealingtuitionandexamcentre.co.uk'; let found = false;
    try { const ref = document.referrer||window.location.href; const hostname=new URL(ref).hostname; if(hostname.includes(domain)){document.getElementById('current_domain').value=hostname;found=true;} } catch(e){}
    if (found) {
        document.querySelectorAll('.mainHeadning').forEach(h=>h.style.backgroundColor='#535353');
        document.querySelectorAll('.sessionFAS').forEach(s=>s.style.color='#535353');
    }
});
</script>
{{-- ealingtuitionandexamcentre end --}}

{{-- bexleytuitionandexamcentre start --}}
<script>
document.addEventListener('DOMContentLoaded', () => {
    const domain = 'bexleytuitionandexamcentre.co.uk'; let found = false;
    try { const ref = document.referrer||window.location.href; const hostname=new URL(ref).hostname; if(hostname.includes(domain)){document.getElementById('current_domain').value=hostname;found=true;} } catch(e){}
    if (found) {
        document.querySelectorAll('.mainHeadning').forEach(h=>h.style.backgroundColor='#448375');
        document.querySelectorAll('.sessionFAS').forEach(s=>s.style.color='#448375');
    }
});
</script>
{{-- bexleytuitionandexamcentre end --}}

{{-- barnettuitionandexamcentre start --}}
<script>
document.addEventListener('DOMContentLoaded', () => {
    const domain = 'barnettuitionandexamcentre.co.uk'; let found = false;
    try { const ref = document.referrer||window.location.href; const hostname=new URL(ref).hostname; if(hostname.includes(domain)){document.getElementById('current_domain').value=hostname;found=true;} } catch(e){}
    if (found) {
        document.querySelectorAll('.mainHeadning').forEach(h=>h.style.backgroundColor='#008000');
        document.querySelectorAll('.sessionFAS').forEach(s=>s.style.color='#008000');
    }
});
</script>
{{-- barnettuitionandexamcentre end --}}

{{-- greenwichtuitionandexamcentre start --}}
<script>
document.addEventListener('DOMContentLoaded', () => {
    const domain = 'greenwichtuitionandexamcentre.co.uk'; let found = false;
    try { const ref = document.referrer||window.location.href; const hostname=new URL(ref).hostname; if(hostname.includes(domain)){document.getElementById('current_domain').value=hostname;found=true;} } catch(e){}
    if (found) {
        document.querySelectorAll('.mainHeadning').forEach(h=>h.style.backgroundColor='#86C4DF');
        document.querySelectorAll('.sessionFAS').forEach(s=>s.style.color='#86C4DF');
    }
});
</script>
{{-- greenwichtuitionandexamcentre end --}}

<script>
/* Keep the exam booking colours in sync with the active centre/domain theme. */
document.addEventListener('DOMContentLoaded', function () {
    const booking = document.querySelector('.lec-booking');
    if (!booking) return;
    const centreThemes = {
        'londonexamcentre.co.uk': '#2A2A70',
        'brenttuitionandexamcentre.co.uk': '#57afbfd6',
        'essexexamcentre.co.uk': '#0070b7',
        'frobeleducation.co.uk': '#F27810',
        'frobeleducation.efrobel.com': '#F27810',
        'camdentuitionandexamcentre.co.uk': '#70A309',
        'croydontuitionandexamcentre.co.uk': '#FD8700',
        'ealingtuitionandexamcentre.co.uk': '#535353',
        'bexleytuitionandexamcentre.co.uk': '#448375',
        'barnettuitionandexamcentre.co.uk': '#008000',
        'greenwichtuitionandexamcentre.co.uk': '#86C4DF'
    };
    let hostname = window.location.hostname;
    try { const sourceUrl = document.referrer||window.location.href; hostname = new URL(sourceUrl).hostname||hostname; } catch(error) {}
    const matchedDomain = Object.keys(centreThemes).find(domain => hostname.includes(domain));
    const primary = matchedDomain ? centreThemes[matchedDomain] : '#F87A14';
    booking.style.setProperty('--lec-primary', primary);
    booking.style.setProperty('--lec-primary-dark', 'color-mix(in srgb, '+primary+' 82%, black)');
    // Also update the page-level brand variable
    const page = document.getElementById('lecPageRoot');
    if (page) page.style.setProperty('--lec-brand', primary);
    const header = document.querySelector('.lec-header');
    if (header) { header.style.setProperty('--lec-brand', primary); header.style.background = primary; }
    const rgbHex = primary.length === 9 ? primary.slice(0, 7) : primary;
    try {
        const channels = rgbHex.match(/[A-Fa-f0-9]{2}/g).slice(0, 3).map(v => parseInt(v, 16));
        booking.style.setProperty('--lec-tint', 'rgba('+channels.join(',')+',0.08)');
        booking.style.setProperty('--lec-border', 'rgba('+channels.join(',')+',0.22)');
    } catch(e) {}
});
</script>

{{-- Page load overlay --}}
<script>
document.addEventListener('DOMContentLoaded', function() {
    const loadingOverlay = document.createElement('div');
    loadingOverlay.id = 'loadingOverlay';
    loadingOverlay.style.cssText = 'position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(255,255,255,.9);display:flex;justify-content:center;align-items:center;z-index:9999;';
    loadingOverlay.innerHTML = '<div style="text-align:center;"><i class="fas fa-spinner fa-spin" style="font-size:48px;color:#57afbfd6;"></i><p style="font-size:20px;color:#2c3e50;margin-top:20px;">Loading, please wait...</p></div>';
    document.body.appendChild(loadingOverlay);
    window.addEventListener('load', function() { loadingOverlay.style.display = 'none'; });
    setTimeout(function() { loadingOverlay.style.display = 'none'; }, 6000);
});
</script>
