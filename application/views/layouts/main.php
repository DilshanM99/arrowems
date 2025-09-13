<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ArrowEMS - <?php echo isset($data['title']) ? $data['title'] : 'Dashboard'; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <script src="https://kit.fontawesome.com/4246126c6e.js" crossorigin="anonymous"></script>
</head>
<body class="bg-gray-100">
    <?php if ($this->session->userdata('user') && strpos($content, 'auth/') === FALSE): ?>
        <?php $this->load->view('components/header'); ?>
        <div class="flex">
            <?php $this->load->view('components/sidebar'); ?>
            <main class="flex-1 p-6">
                <?php $this->load->view($content, isset($data) ? $data : []); ?>
            </main>
        </div>
        <?php $this->load->view('components/footer'); ?>
    <?php else: ?>
        <?php $this->load->view($content, isset($data) ? $data : []); ?>
    <?php endif; ?>
</body>
</html>