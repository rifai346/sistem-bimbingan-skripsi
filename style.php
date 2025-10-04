 <link rel="preconnect" href="https://fonts.gstatic.com">
 <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;600;700;800&display=swap" rel="stylesheet">
 <link rel="stylesheet" href="../template/dist/assets/css/bootstrap.css">
 <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">


 <link rel="stylesheet" href="../template/dist/assets/vendors/iconly/bold.css">

 <link rel="stylesheet" href="../template/dist/assets/vendors/perfect-scrollbar/perfect-scrollbar.css">
 <link rel="stylesheet" href="../template/dist/assets/vendors/bootstrap-icons/bootstrap-icons.css">
 <link rel="stylesheet" href="../template/dist/assets/css/app.css">
 <link rel="shortcut icon" href="../template/dist/assets/images/favicon.svg" type="image/x-icon">

 <link rel="stylesheet" href="../template/dist/assets/vendors/simple-datatables/style.css">
 <link rel="stylesheet" href="../template/dist/assets/css/widgets/chat.css">

 <style>
     /* Sidebar */
     #sidebar {
         width: 240px;
         position: fixed;
         top: 0;
         left: 0;
         bottom: 0;
         transition: transform 0.3s ease;
         z-index: 1050;
     }


     #sidebar .nav-link {
         color: #bbb;
         padding: 10px 20px;
         display: block;
         transition: 0.2s;
     }

     #sidebar .nav-link:hover,
     #sidebar .nav-link.active {
         background: #1abc9c;
         color: #fff;
     }

     #sidebar.hidden {
         transform: translateX(-100%);
     }

     /* Konten utama */
     #main {
         margin-top: auto;
         padding: 80px 20px 20px;
     }

     /* Navbar */
     .navbar {
         height: 60px;
         display: flex;
         align-items: center;
         padding: 0 15px;
         background: #5a8dee;
         color: #fff;
         position: fixed;
         top: 0;
         left: 0;
         right: 0;
         z-index: 1100;
         /* lebih besar dari sidebar (1050) */
     }


     #main .navbar {

         /* biar pas dan nggak numpuk sidebar */
         position: fixed;
         /* biar tetep di atas */
         top: 0;
         z-index: 200;
         background: #fff;
         border-bottom: 1px solid #ddd;
     }

     .burger-btn {
         border: none;
         background: transparent;
         color: #fff;
         font-size: 1.8rem;
         cursor: pointer;
         z-index: 1200;
         /* lebih tinggi lagi */
         padding: 5px 10px;
         /* biar area klik lebih lebar */
         margin-left: 280px !important;
         /* default: pojok kiri */
         transition: margin-left 0.3s ease;
         position: relative;
     }

     /* kalau sidebar muncul, geser burger */
     #sidebar:not(.hidden)~#main .navbar .burger-btn {
         margin-left: 280px !important;
         /* lebar sidebar */

     }

     .card {
         border-radius: 12px;
         border: none;
         box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
         margin-bottom: 20px;
     }

     .card-header {
         border-radius: 12px 12px 0 0 !important;
     }

     .chat-content {
         padding: 10px;
     }

     .chat-message {
         padding: 10px 15px;
         border-radius: 15px;
         margin-bottom: 10px;
         max-width: 75%;
         word-wrap: break-word;
     }

     .chat .chat-message {
         background: #5a8dee;
         color: #1e293b;
         border-radius: 12px 12px 0 12px;
     }

     .chat-left .chat-message {
         background: #e2e8f0;
         color: #1e293b;
         border-radius: 12px 12px 12px 0;
     }

     /* ===== BUTTONS ===== */
     .btn-primary {
         background: #5a8dee;
         border: none;
         border-radius: 8px;
         padding: 8px 16px;
     }

     .btn-primary:hover {
         background: #3b6fd6;
     }

     .btn-success {
         border-radius: 8px;
     }

     .btn-secondary {
         border-radius: 8px;
     }

     /* ===== ACCORDION (BAB Progress) ===== */
     .accordion .card-header {
         cursor: pointer;
         font-weight: 600;
     }

     .accordion .collapse-title {
         display: flex;
         align-items: center;
         gap: 8px;
     }

     /* ===== DISABLED OVERLAY ===== */
     .card.disabled-overlay {
         opacity: 0.6;
         pointer-events: none;
         position: relative;
     }

     .card.disabled-overlay::after {
         content: "";
         position: absolute;
         inset: 0;
         background: rgba(255, 255, 255, 0.5);
         border-radius: 12px;
     }
 </style>