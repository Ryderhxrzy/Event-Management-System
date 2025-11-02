<?php if(isset($_SESSION['sweet_alert'])): ?>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true
        });

        let alertConfig = {
            icon: '<?php echo $_SESSION['sweet_alert']['type']; ?>',
            title: '<?php echo $_SESSION['sweet_alert']['title']; ?>',
            text: '<?php echo $_SESSION['sweet_alert']['text']; ?>',
            customClass: {
                popup: 'colored-toast'
            },
            showConfirmButton: true,
            confirmButtonColor: '#4CAF50',
            allowOutsideClick: false
        };

        <?php if(isset($_SESSION['sweet_alert']['footer'])): ?>
            alertConfig.footer = '<?php echo $_SESSION['sweet_alert']['footer']; ?>';
        <?php endif; ?>

        <?php if(isset($_SESSION['sweet_alert']['redirect'])): ?>
            alertConfig.willClose = () => {
                window.location.href = '<?php echo $_SESSION['sweet_alert']['redirect']; ?>';
            }
        <?php endif; ?>

        switch('<?php echo $_SESSION['sweet_alert']['type']; ?>') {
            case 'success':
                alertConfig.timer = 2000;
                alertConfig.timerProgressBar = true;
                break;
            case 'error':
                alertConfig.timer = null;
                break;
            case 'warning':
                alertConfig.timer = 4000;
                break;
        }

        Swal.fire(alertConfig);
    });
</script>
<?php 
    unset($_SESSION['sweet_alert']);
endif; 
?>