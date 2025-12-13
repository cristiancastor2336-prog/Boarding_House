document.addEventListener('DOMContentLoaded', function () {
    const viewModal = document.getElementById('viewModal');
    const closeViewBtn = document.getElementById('closeViewModal');

    const feedbackModal = document.getElementById('feedbackModal');
    const openFeedbackBtn = document.getElementById('openFeedbackModal');
    const closeFeedbackBtn = document.getElementById('closeFeedbackModal');

    const paymentModal = document.getElementById('paymentModal');
    const closePaymentBtn = document.getElementById('closePaymentModal');
    const paymentAmountInput = document.getElementById('paymentAmount');
    const btnPayFull = document.getElementById('btnPayFull');
    const btnPayMinimum = document.getElementById('btnPayMinimum');
    const btnPayHalf = document.getElementById('btnPayHalf');
    const paymentForm = document.getElementById('paymentForm');
    const dueDateWarning = document.getElementById('dueDateWarning');
    const partialPaymentNote = document.getElementById('partialPaymentNote');

    let currentPropertyBalance = 0;
    let isDueDate = false;

    if (closeViewBtn) {
        closeViewBtn.addEventListener('click', function () {
            viewModal.style.display = 'none';
        });
    }

    document.querySelectorAll('.view-property-btn').forEach(button => {
        button.addEventListener('click', function () {
            const data = this.dataset;

            document.getElementById('viewPropertyId').textContent = '#' + data.id;
            document.getElementById('viewTitle').textContent = data.title;
            document.getElementById('viewType').textContent = data.type;
            document.getElementById('viewDescription').textContent = data.description;
            document.getElementById('viewLocation').textContent = data.location;
            document.getElementById('viewPropertyPrice').textContent = '₱' + data.propertyPrice;
            document.getElementById('viewBalance').textContent = '₱' + data.balance;
            document.getElementById('viewStartDate').textContent = data.startDate;
            document.getElementById('viewDueDate').textContent = data.dueDate;
            document.getElementById('viewStatus').textContent = data.status;

            viewModal.style.display = 'block';
        });
    });

    openFeedbackBtn.addEventListener('click', function () {
        feedbackModal.style.display = 'block';
    });

    closeFeedbackBtn.addEventListener('click', function () {
        feedbackModal.style.display = 'none';
    });

    closePaymentBtn.addEventListener('click', function () {
        paymentModal.style.display = 'none';
    });

    window.addEventListener('click', function (event) {
        if (event.target === viewModal) {
            viewModal.style.display = 'none';
        }
        if (event.target === feedbackModal) {
            feedbackModal.style.display = 'none';
        }
        if (event.target === paymentModal) {
            paymentModal.style.display = 'none';
        }
    });

    document.querySelectorAll('.pay-btn:not(.disabled)').forEach(button => {
        button.addEventListener('click', function () {
            const data = this.dataset;
            currentPropertyBalance = parseFloat(data.balance);
            isDueDate = data.isDueDate === '1';

            document.getElementById('paymentPropertyId').value = data.id;
            document.getElementById('paymentPropertyTitle').textContent = data.title;
            document.getElementById('paymentRemainingBalance').textContent =
                '₱' + parseFloat(data.balance).toFixed(2);

            paymentAmountInput.max = currentPropertyBalance;
            paymentAmountInput.value = '';

            if (isDueDate) {
                dueDateWarning.style.display = 'block';
                partialPaymentNote.style.display = 'none';
                paymentAmountInput.value = currentPropertyBalance.toFixed(2);
                paymentAmountInput.readOnly = true;
                paymentAmountInput.min = currentPropertyBalance;
            } else {
                dueDateWarning.style.display = 'none';
                partialPaymentNote.style.display = 'block';
                paymentAmountInput.readOnly = false;
                paymentAmountInput.min = 1.00;
            }

            paymentModal.style.display = 'block';
        });
    });

    btnPayFull.addEventListener('click', function () {
        if (!isDueDate) {
            paymentAmountInput.value = currentPropertyBalance.toFixed(2);
        }
    });

    btnPayMinimum.addEventListener('click', function () {
        if (!isDueDate) {
            const minAmount = Math.min(1.00, currentPropertyBalance);
            paymentAmountInput.value = minAmount.toFixed(2);
        }
    });

    btnPayHalf.addEventListener('click', function () {
        if (!isDueDate) {
            const halfAmount = currentPropertyBalance / 2;
            paymentAmountInput.value = halfAmount.toFixed(2);
        }
    });

    paymentForm.addEventListener('submit', function (e) {
        const paymentAmount = parseFloat(paymentAmountInput.value);

        if (paymentAmount <= 0) {
            e.preventDefault();
            alert('Payment amount must be greater than zero.');
            return;
        }

        if (paymentAmount > currentPropertyBalance) {
            e.preventDefault();
            alert('Payment amount cannot exceed the remaining balance.');
            return;
        }

        if (isDueDate && paymentAmount !== currentPropertyBalance) {
            e.preventDefault();
            alert('Full payment is required as the due date has been reached.');
            return;
        }

        if (!isDueDate && paymentAmount < 1.00) {
            e.preventDefault();
            alert('Minimum payment amount is ₱1.00.');
            return;
        }
    });
});