import './bootstrap';

const rupiah = new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    maximumFractionDigits: 0,
});

const savingRange = document.querySelector('#savingRange');
const savingLabel = document.querySelector('#savingLabel');
const savingTotal = document.querySelector('#savingTotal');
const savingReturn = document.querySelector('#savingReturn');
const savingBenefit = document.querySelector('#savingBenefit');

function updateSavings() {
    if (!savingRange || !savingLabel || !savingTotal || !savingReturn || !savingBenefit) {
        return;
    }

    const monthlySaving = Number(savingRange.value);
    const total = monthlySaving * 12;
    const estimatedReturn = Math.round(total * 0.082);

    savingLabel.textContent = rupiah.format(monthlySaving);
    savingTotal.textContent = rupiah.format(total);
    savingReturn.textContent = rupiah.format(estimatedReturn);
    savingBenefit.textContent = rupiah.format(total + estimatedReturn);
}

savingRange?.addEventListener('input', updateSavings);
updateSavings();
