// Scripts personalizados BookManager
document.addEventListener('DOMContentLoaded', () => {
    // Auto-ocultar alertas después de 5 segundos si existen
    const alerts = document.querySelectorAll('.alert-dismissible');
    alerts.forEach(alert => {
        setTimeout(() => {
            const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
            if (bsAlert) bsAlert.close();
        }, 5000);
    });
});
