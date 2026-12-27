<style id="professional-pdf-print">
        @page {
            size: A4 portrait;
            margin: 14mm 12mm 16mm
        }
        @media print {
            html,body {
                width: 100%!important;
                height: auto!important;
                background: #fff!important;
                color: #17251d!important;
                overflow: visible!important
            }
            body {
                font-family: Arial,Helvetica,sans-serif!important;
                font-size: 10pt!important;
                animation: none!important
            }
            * {
                -webkit-print-color-adjust: exact!important;
                print-color-adjust: exact!important;
                animation: none!important;
                transition: none!important;
                text-shadow: none!important
            }
            #sidebar,#overlay,body>header,main>header,.ai-floating,.no-print,#menuButton,
            .feature-sim,.feature-orbit,.feature-spark,.motion-cursor-glow {
                display: none!important
            }
            main {
                display: block!important;
                width: 100%!important;
                max-width: none!important;
                margin: 0!important;
                padding: 0!important
            }
            main>div {
                width: 100%!important;
                max-width: none!important;
                margin: 0!important;
                padding: 0!important
            }
            .print-report-heading {
                display: block!important;
                margin: 0 0 16pt!important;
                padding: 0 0 10pt!important;
                border-bottom: 2px solid #174b38!important
            }
            .print-report-heading h1 {
                font-size: 19pt!important;
                font-weight: 800!important;
                color: #174b38!important;
                margin: 0 0 4pt!important
            }
            .print-report-heading p {
                font-size: 8.5pt!important;
                color: #52645a!important;
                margin: 2pt 0!important
            }
            section {
                display: block!important;
                visibility: visible!important;
                opacity: 1!important;
                transform: none!important;
                margin: 0 0 14pt!important
            }
            section>div, .panel,.stat-card,.weather-card {
                break-inside: avoid!important;
                page-break-inside: avoid!important
            }
            .panel,.stat-card,.weather-card {
                box-shadow: none!important;
                border: 1px solid #dce5dc!important;
                background: #fff!important
            }
            .hero {
                min-height: 0!important;
                padding: 16pt!important;
                margin-bottom: 12pt!important;
                background: #174b38!important;
                color: #fff!important;
                break-inside: avoid!important
            }
            .hero-orb,.farm-sun,.farm-cloud,.farm-bird,.farm-row {
                display: none!important
            }
            h1,h2,h3,h4 {
                color: #174b38!important;
                break-after: avoid!important;
                page-break-after: avoid!important
            }
            .hero h1,.hero h1 span,.hero p,.hero .text-green-100 {
                color: #fff!important
            }
            p,li,td,th {
                orphans: 3;
                widows: 3
            }
            .chart-wrap {
                height: auto!important;
                max-height: none!important;
                overflow: visible!important;
                break-inside: avoid!important
            }
            canvas {
                max-width: 100%!important;
                height: auto!important;
                break-inside: avoid!important
            }
            table {
                width: 100%!important;
                border-collapse: collapse!important;
                font-size: 8pt!important
            }
            thead {
                display: table-header-group!important
            }
            tr {
                break-inside: avoid!important;
                page-break-inside: avoid!important
            }
            th,td {
                border: 1px solid #dce5dc!important;
                padding: 5pt!important;
                white-space: normal!important
            }
            .overflow-x-auto {
                overflow: visible!important
            }
            .reveal {
                opacity: 1!important;
                transform: none!important
            }
            a {
                color: inherit!important;
                text-decoration: none!important
            }
            .print-report-footer {
                display: block!important;
                margin-top: 18pt!important;
                padding-top: 7pt!important;
                border-top: 1px solid #dce5dc!important;
                font-size: 8pt!important;
                color: #66756b!important
            }
        }
        .print-report-heading,.print-report-footer {
            display: none
        }
    </style>