(function () {
    'use strict';
    var root = document.querySelector('.ecw-fr-page');
    if (!root) return;

    // 1. Focus & prefill format on CTA clicks
    root.querySelectorAll('[data-fr-focus]').forEach(function (link) {
        link.addEventListener('click', function (event) {
            if (event.ctrlKey || event.metaKey || event.shiftKey || event.altKey || event.button !== 0) return;
            var form = document.getElementById(link.hash.slice(1));
            if (!form) return;
            var message = form.querySelector('[name="message"]');
            if (message && link.dataset.frFormat) {
                var requested = 'Interested in: ' + link.dataset.frFormat;
                var previous = message.value.replace(/^Interested in: [^\n]*(\n|$)/, '');
                message.value = requested + (previous ? '\n' + previous : '');
            }
            window.requestAnimationFrame(function () {
                var input = form.querySelector('[name="name"]');
                if (input) input.focus({ preventScroll: true });
            });
        });
    });

    // 2. Interactive ROI & Revenue Model Calculator
    var roiSection = document.getElementById('roi-calculator');
    if (roiSection) {
        var currentFormat = 'studio';
        var currentCars = 28;
        var roiData = {
            wash: {
                multiplier: 17000,
                margin: '64% - 70%',
                breakeven: '8 - 11 Months'
            },
            studio: {
                multiplier: 22000,
                margin: '68% - 74%',
                breakeven: '7 - 10 Months'
            },
            spa: {
                multiplier: 34000,
                margin: '72% - 78%',
                breakeven: '6 - 9 Months'
            }
        };

        var carsSlider = document.getElementById('carsRangeSlider');
        var carsDisplay = document.getElementById('carsValueDisplay');
        var revDisplay = document.getElementById('roiRevDisplay');
        var marginDisplay = document.getElementById('roiMarginDisplay');
        var breakevenDisplay = document.getElementById('roiBreakevenDisplay');
        var formatButtons = roiSection.querySelectorAll('.ecw-fr-roi-format-btn');
        var throughputBtns = roiSection.querySelectorAll('.ecw-fr-roi-preset-btn');

        function formatINR(val) {
            return '₹' + Number(val).toLocaleString('en-IN');
        }

        function updateCalculations() {
            var data = roiData[currentFormat] || roiData.studio;
            var baseRev = Math.round((currentCars * data.multiplier) / 1000) * 1000;
            var upperRev = Math.round((baseRev * 1.32) / 1000) * 1000;

            if (revDisplay) {
                revDisplay.textContent = formatINR(baseRev) + ' - ' + formatINR(upperRev);
            }
            if (marginDisplay) {
                marginDisplay.textContent = data.margin;
            }
            if (breakevenDisplay) {
                breakevenDisplay.textContent = data.breakeven;
            }
            if (carsDisplay) {
                carsDisplay.textContent = '~' + currentCars + ' Cars / Day';
            }
            throughputBtns.forEach(function (b) {
                var v = parseInt(b.getAttribute('data-val'), 10);
                b.classList.toggle('is-active', v === currentCars);
            });
        }

        formatButtons.forEach(function (btn) {
            btn.addEventListener('click', function () {
                formatButtons.forEach(function (b) {
                    b.classList.remove('is-active');
                    b.setAttribute('aria-pressed', 'false');
                });
                btn.classList.add('is-active');
                btn.setAttribute('aria-pressed', 'true');
                currentFormat = btn.getAttribute('data-format') || 'studio';
                updateCalculations();
            });
        });

        if (carsSlider) {
            carsSlider.addEventListener('input', function (e) {
                currentCars = parseInt(e.target.value, 10) || 28;
                updateCalculations();
            });
        }

        throughputBtns.forEach(function (btn) {
            btn.addEventListener('click', function () {
                var val = parseInt(btn.getAttribute('data-val'), 10);
                if (carsSlider && val) {
                    carsSlider.value = val;
                    currentCars = val;
                    updateCalculations();
                }
            });
        });

        updateCalculations();
    }

    // 3. Exclusive Accordion behavior in Support Ecosystem & FAQ Section
    ['.ecw-fr-support-section .ecw-fr-accordion', '.ecw-fr-faq-list'].forEach(function (selector) {
        var list = document.querySelectorAll(selector + ' details');
        list.forEach(function (det) {
            det.addEventListener('toggle', function () {
                if (det.open) {
                    list.forEach(function (other) {
                        if (other !== det && other.open) {
                            other.open = false;
                        }
                    });
                }
            });
        });
    });

    // 4. Mobile Quick Nav active state
    var mobileNavLinks = root.querySelectorAll('.ecw-fr-mobile-tabnav a');
    if (mobileNavLinks.length) {
        mobileNavLinks.forEach(function (a) {
            a.addEventListener('click', function () {
                mobileNavLinks.forEach(function (el) { el.classList.remove('is-active'); });
                a.classList.add('is-active');
            });
        });
    }
})();
