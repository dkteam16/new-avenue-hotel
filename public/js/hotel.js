// Sticky navbar
const nav = document.getElementById('mainNav');
if (nav) {
  window.addEventListener('scroll', () => {
    nav.classList.toggle('scrolled', window.scrollY > 60);
  });
}

// Scroll reveal
const reveals = document.querySelectorAll('.reveal');
if (reveals.length) {
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(e => { if (e.isIntersecting) e.target.classList.add('visible'); });
  }, { threshold: 0.1 });
  reveals.forEach(el => observer.observe(el));
}

// Set default booking dates
const checkIn  = document.getElementById('check_in_quick');
const checkOut = document.getElementById('check_out_quick');
if (checkIn && checkOut) {
  const today    = new Date();
  const tmr      = new Date(today); tmr.setDate(tmr.getDate() + 1);
  const dayAfter = new Date(today); dayAfter.setDate(dayAfter.getDate() + 2);
  const fmt = d => d.toISOString().split('T')[0];
  checkIn.value  = fmt(tmr);
  checkOut.value = fmt(dayAfter);
  checkIn.min    = fmt(today);
  checkOut.min   = fmt(tmr);
  checkIn.addEventListener('change', () => {
    const next = new Date(checkIn.value);
    next.setDate(next.getDate() + 1);
    checkOut.min   = checkIn.value;
    checkOut.value = fmt(next);
  });
}

// Booking form date constraints
const ciInput = document.getElementById('check_in');
const coInput = document.getElementById('check_out');
if (ciInput && coInput) {
  const today = new Date().toISOString().split('T')[0];
  ciInput.min = today;
  ciInput.addEventListener('change', () => {
    coInput.min = ciInput.value;
    if (coInput.value <= ciInput.value) {
      const next = new Date(ciInput.value);
      next.setDate(next.getDate() + 1);
      coInput.value = next.toISOString().split('T')[0];
    }
  });
}

// Live price calculator on booking form
function calculatePrice() {
  const ciVal    = document.getElementById('check_in')?.value;
  const coVal    = document.getElementById('check_out')?.value;
  const rateType = document.getElementById('rate_type')?.value;
  const priceDiv = document.getElementById('price_preview');
  if (!ciVal || !coVal || !priceDiv) return;

  const ci = new Date(ciVal);
  const co = new Date(coVal);
  if (co <= ci) return;

  const weekdayPrice = parseFloat(priceDiv.dataset.weekday || 0);
  const weekendPrice = parseFloat(priceDiv.dataset.weekend || 0);
  const hasWeekend   = priceDiv.dataset.hasWeekend === '1';
  const hasWeekly    = priceDiv.dataset.hasWeekly  === '1';
  const weeklyPrice  = parseFloat(priceDiv.dataset.weekly || 0);
  const dailyPrice   = parseFloat(priceDiv.dataset.daily  || 0);

  let total    = 0;
  const totalDays = Math.round((co - ci) / (1000 * 60 * 60 * 24));

  if (weekdayPrice > 0) {
    let d = new Date(ci);
    while (d < co) {
      const dow = d.getDay();
      const isWeekend = dow === 0 || dow === 6;
      total += (isWeekend && hasWeekend && weekendPrice > 0) ? weekendPrice : weekdayPrice;
      d.setDate(d.getDate() + 1);
    }
  } else if (hasWeekly && dailyPrice > 0) {
    if (totalDays >= 7 && weeklyPrice > 0) {
      const weeks = Math.floor(totalDays / 7);
      const rem   = totalDays % 7;
      total = (weeks * weeklyPrice) + (rem * dailyPrice);
    } else {
      total = totalDays * dailyPrice;
    }
  }

  if (rateType === 'non_refundable') total = total * 0.85;

  const nights = document.getElementById('nights_count');
  const totalEl = document.getElementById('total_price_display');
  if (nights)  nights.textContent  = totalDays + (totalDays === 1 ? ' night' : ' nights');
  if (totalEl) totalEl.textContent = '$' + total.toFixed(2);
}

['check_in','check_out','rate_type'].forEach(id => {
  document.getElementById(id)?.addEventListener('change', calculatePrice);
});
document.addEventListener('DOMContentLoaded', calculatePrice);
