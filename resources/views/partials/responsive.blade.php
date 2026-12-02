{{--
    Gaya responsif bersama (Mobile-First) untuk layout landing, panel, dan app.
    Tidak mengubah warna/tipografi; hanya perilaku di layar kecil + aksesibilitas.

    Cara pakai tabel yang menjadi kartu di ponsel:
      <div class="rtable-wrap ..."> <table class="rtable ..."> ... <td data-label="Kode"> ...
      Kolom aksi: <td class="rt-actions"> ...
--}}
<style>
    /* ---------- Dasar ---------- */
    html {
        -webkit-text-size-adjust: 100%;
        text-size-adjust: 100%;
    }

    img,
    video {
        max-width: 100%;
    }

    body {
        overflow-wrap: break-word;
    }

    /* Fokus keyboard terlihat jelas (a11y) */
    a:focus-visible,
    button:focus-visible,
    summary:focus-visible,
    [role="button"]:focus-visible {
        outline: 2px solid #F2B95C;
        outline-offset: 2px;
    }

    /* Hindari kontrol date/time melebihi lebar kolom di Safari/Chrome mobile */
    input[type="date"],
    input[type="time"],
    input[type="number"],
    select,
    textarea {
        max-width: 100%;
    }

    input[type="date"],
    input[type="time"] {
        min-width: 0;
    }

    /* ---------- Ponsel (< 768px) ---------- */
    @media (max-width: 767.98px) {

        /* 16px mencegah iOS memperbesar layar saat input difokuskan */
        input:not([type=checkbox]):not([type=radio]):not([type=hidden]):not([type=file]),
        select,
        textarea {
            font-size: 16px !important;
        }

        /* Area sentuh yang nyaman */
        select,
        input[type="date"],
        input[type="time"] {
            min-height: 44px;
        }

        input[type="checkbox"],
        input[type="radio"] {
            width: 1.125rem;
            height: 1.125rem;
        }

        /* Tabel -> kartu */
        .rtable-wrap {
            background: transparent !important;
            border: 0 !important;
            overflow: visible !important;
            border-radius: 0 !important;
        }

        .rtable,
        .rtable tbody {
            display: block;
            width: 100%;
        }

        .rtable thead {
            display: none;
        }

        .rtable tr {
            display: block;
            margin: 0 0 .75rem;
            padding: .5rem .875rem;
            border: 1px solid rgba(255, 255, 255, .15);
            border-radius: .75rem;
            background: rgba(0, 0, 0, .4);
        }

        .rtable td {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 1rem;
            padding: .45rem 0;
            text-align: right;
            white-space: normal !important;
            min-width: 0;
            border: 0;
        }

        .rtable td+td {
            border-top: 1px solid rgba(255, 255, 255, .08);
        }

        .rtable td::before {
            content: attr(data-label);
            flex: 0 0 38%;
            max-width: 38%;
            text-align: left;
            font-size: .75rem;
            font-weight: 600;
            color: rgba(255, 255, 255, .6);
            padding-top: .15rem;
        }

        .rtable td:not([data-label])::before {
            display: none;
        }

        .rtable td>* {
            min-width: 0;
        }

        .rtable td[colspan] {
            display: block;
            text-align: center;
            border: 0;
        }

        .rtable td.rt-actions {
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: .5rem;
            padding-top: .75rem;
        }

        .rtable td.rt-actions::before {
            display: none;
        }

        .rtable td.rt-actions>a,
        .rtable td.rt-actions>button,
        .rtable td.rt-actions form button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 40px;
            padding: 0 1rem;
            border: 1px solid rgba(255, 255, 255, .25);
            border-radius: 9999px;
            font-size: .875rem;
            margin: 0 !important;
        }

        .rtable td.rt-actions form {
            display: inline-flex;
            margin: 0;
        }

        .rtable td.rt-grow {
            flex-direction: column;
            align-items: stretch;
            text-align: left;
        }

        .rtable td.rt-grow::before {
            flex: none;
            max-width: none;
            padding: 0 0 .25rem;
        }

        /* sel berisi input (jam operasional) */
        .rtable td input[type="time"],
        .rtable td input[type="number"] {
            width: 8.5rem;
            text-align: right;
        }

        .rtable .rt-v {
            flex: 1 1 auto;
            min-width: 0;
            text-align: right;
        }

        .rtable .rt-inline {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: .5rem;
            white-space: nowrap;
        }

        .rtable .rt-inline input {
            width: 6rem !important;
        }

        .rtable td.rt-head {
            flex-direction: column;
            align-items: flex-start;
            gap: .15rem;
            font-size: 1rem;
            font-weight: 700;
            color: #F2B95C;
            justify-content: flex-start;
            text-align: left;
        }

        .rtable td.rt-head>div {
            text-align: left;
        }

        .rtable td.rt-head::before {
            display: none;
        }
    }

    /* ---------- Tablet & atas: tabel tetap bisa digeser, tidak memecah halaman ---------- */
    @media (min-width: 768px) {
        .rtable-wrap {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }
    }
</style>
