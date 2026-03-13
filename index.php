<?php include 'components/header.php'; ?>

<body class="antialiased selection:bg-primary selection:text-white relative min-h-screen flex flex-col text-gray-800 overflow-x-hidden">

    <div class="area">
        <ul class="circles">
            <li></li><li></li><li></li><li></li><li></li>
            <li></li><li></li><li></li><li></li><li></li>
        </ul>
    </div>

    <div id="toast" class="fixed top-5 right-5 z-[60] transform transition-all duration-500 translate-x-full opacity-0 flex items-center p-3 text-gray-700 bg-white rounded-xl shadow-xl border-l-4" role="alert">
        <div id="toastIcon" class="inline-flex items-center justify-center flex-shrink-0 w-6 h-6 rounded-md"></div>
        <div id="toastMessage" class="ml-2 text-xs font-bold">Pesan di sini</div>
    </div>

    <?php include 'components/navbar.php'; ?>

    <main class="flex-1 flex flex-col w-full relative z-10">
        <?php include 'pages/login.php'; ?>
        <?php include 'pages/student.php'; ?>
        <?php include 'pages/admin.php'; ?>
    </main>

    <?php include 'components/footer.php'; ?>

    <?php include 'components/scripts.php'; ?>

</body>
</html>