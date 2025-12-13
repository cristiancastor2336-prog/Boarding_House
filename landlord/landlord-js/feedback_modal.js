document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('feedbackModal');
    const openBtn = document.getElementById('openFeedbackModal');
    const closeBtn = document.getElementById('closeModal');

    openBtn.addEventListener('click', function () {
        modal.style.display = 'block';
    });

    closeBtn.addEventListener('click', function () {
        modal.style.display = 'none';
    });

    window.addEventListener('click', function (event) {
        if (event.target === modal) {
            modal.style.display = 'none';
        }
    });
});