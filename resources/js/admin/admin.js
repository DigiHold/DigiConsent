(function() {
    'use strict';

    const i18n = (window.digiconsentAdmin && window.digiconsentAdmin.i18n) || {};

    const DigiConsentAdmin = {
        range: { days: 30 },

        init: function() {
            this.initTabSelect();
            this.initColorPicker();
            this.initConditionalFields();
            this.initSwitchedFields();
            this.initPreview();
            this.initSaveBar();
            this.initExportImport();
            this.initCopy();
            this.initMediaUploader();
            this.initScriptTabs();
            this.initCodeEditors();
            this.initAnalytics();
        },

        // Narrow screens: the list of tabs is a select that opens the chosen tab.
        initTabSelect: function() {
            document.querySelectorAll('[data-tab-select]').forEach(select => {
                select.addEventListener('change', () => {
                    window.location.href = select.value;
                });
            });
        },

        initColorPicker: function() {
            if (typeof Coloris === 'undefined' || !document.querySelector('[data-coloris]')) {
                return;
            }

            document.querySelectorAll('.digiconsent-color-picker[data-alpha-enabled="true"]').forEach(input => {
                input.setAttribute('data-coloris-alpha', 'true');
            });

            Coloris({
                el: '.digiconsent-color-picker',
                theme: 'polaroid',
                themeMode: 'light',
                format: 'hex',
                formatToggle: true,
                alpha: true,
                clearButton: false,
                swatches: ['#ffffff', '#f9fafa', '#e2e6e5', '#9aa5a2', '#1f2d2b', '#111827', '#2b8262', '#3ca47d', '#c62828']
            });

            // Coloris wraps each field, so the swatch shows the colour as it is typed.
            document.querySelectorAll('.digiconsent-color-picker').forEach(input => {
                input.dispatchEvent(new Event('input', { bubbles: true }));
            });
        },

        // The control a condition reads: the field of that setting in the same form.
        controlValue: function(key) {
            const name = `digiconsent_settings[${key}]`;
            const checkbox = document.querySelector(`input[type="checkbox"][name="${name}"]`);
            if (checkbox) {
                return checkbox.checked ? '1' : '0';
            }
            const radio = document.querySelector(`input[type="radio"][name="${name}"]:checked`);
            if (radio) {
                return radio.value;
            }
            const field = document.querySelector(`select[name="${name}"], input[name="${name}"]:not([type="hidden"])`);
            return field ? field.value : null;
        },

        // Rows and sections with data-show-when show while another field has a value.
        initConditionalFields: function(container = null) {
            const scope = container || document;
            const fields = Array.from(scope.querySelectorAll('[data-show-when]'));

            if (!fields.length) {
                return;
            }

            const update = () => {
                fields.forEach(field => {
                    const rule = field.closest('.digiconsent-location-rule');
                    const when = field.dataset.showWhen;
                    let value = null;

                    if (rule) {
                        // Inside a Pro location rule: only its own target and layout are handled here.
                        const own = { target_type: '.digiconsent-rule-target-type:checked', layout: '.digiconsent-rule-layout:checked' }[when];
                        if (!own) {
                            return;
                        }
                        const input = rule.querySelector(own);
                        value = input ? input.value : null;
                    } else {
                        value = this.controlValue(when);
                    }

                    if (value === null) {
                        return;
                    }

                    let show;
                    if (field.dataset.showValue !== undefined) {
                        show = value === field.dataset.showValue;
                    } else if (field.dataset.showNot !== undefined) {
                        show = value !== field.dataset.showNot && value !== '';
                    } else {
                        show = value !== '' && value !== '0';
                    }

                    field.classList.toggle('digiconsent-field-visible', show);
                });
            };

            scope.addEventListener('change', update);
            update();
        },

        // A switch with its text: the text can be edited while the switch is on.
        initSwitchedFields: function() {
            document.querySelectorAll('[data-enables]').forEach(toggle => {
                const field = document.getElementById(toggle.dataset.enables);
                if (!field) {
                    return;
                }
                const sync = () => {
                    field.readOnly = !toggle.checked;
                };
                toggle.addEventListener('change', sync);
                sync();
            });
        },

        // The banner preview follows the fields of General and Design.
        initPreview: function() {
            const page = document.querySelector('[data-preview-page]');
            if (!page) {
                return;
            }

            const banner = page.querySelector('.digiconsent-preview-banner');
            const slot = name => page.querySelector(`[data-preview="${name}"]`);
            const style = JSON.parse(page.dataset.style || '{}');
            const vars = {
                bg: '--preview-bg', pre: '--preview-pre', heading: '--preview-heading', text: '--preview-text',
                radius: '--preview-radius', 'accept-bg': '--preview-accept-bg', 'accept-text': '--preview-accept-text',
                'reject-bg': '--preview-reject-bg', 'reject-text': '--preview-reject-text',
                'settings-bg': '--preview-settings-bg', 'settings-text': '--preview-settings-text'
            };
            const keys = {
                background_color: 'bg', pre_heading_color: 'pre', heading_color: 'heading', text_color: 'text',
                accept_button_color: 'accept-bg', accept_button_text_color: 'accept-text',
                reject_button_color: 'reject-bg', reject_button_text_color: 'reject-text',
                settings_button_color: 'settings-bg', settings_button_text_color: 'settings-text'
            };

            const paint = () => {
                Object.keys(vars).forEach(key => {
                    if (style[key]) {
                        banner.style.setProperty(vars[key], style[key]);
                    }
                });
                banner.style.setProperty('--preview-shadow', style.shadow ? '0 0 20px 0 rgba(0, 0, 0, 0.1)' : 'none');
                page.style.setProperty('--preview-overlay', (parseInt(style.overlay, 10) || 0) / 100);
            };
            paint();

            const form = page.closest('form');

            form.addEventListener('input', event => {
                const field = event.target;
                const key = (field.name || '').replace(/^digiconsent_settings\[(.*)\]$/, '$1');

                if (field.dataset.feeds && slot(field.dataset.feeds)) {
                    slot(field.dataset.feeds).textContent = field.value;
                    if (field.dataset.feeds === 'pre_heading') {
                        slot('pre_heading').hidden = field.value === '';
                    }
                }

                if (keys[key]) {
                    style[keys[key]] = field.value;
                    paint();
                }

                if (field.dataset.cssFeed === 'radius') {
                    style.radius = field.value;
                    paint();
                } else if (field.dataset.cssFeed === 'overlay') {
                    style.overlay = field.value;
                    paint();
                }
            });

            form.addEventListener('change', event => {
                const field = event.target;

                if (field.dataset.previewLayout) {
                    page.dataset.layout = field.value;
                } else if (field.dataset.previewPosition) {
                    page.dataset.position = field.value;
                } else if (field.dataset.previewPrivacy) {
                    slot('privacy').hidden = field.value === '0';
                } else if (field.dataset.enables) {
                    const button = slot(field.dataset.enables.replace(/^digiconsent_(.*)_button_text$/, '$1'));
                    if (button) {
                        button.hidden = !field.checked;
                    }
                } else if (field.dataset.cssFeed === 'shadow') {
                    style.shadow = field.checked;
                    paint();
                } else if (field.dataset.cssFeed === 'logo') {
                    slot('logo').hidden = !field.checked;
                } else if (field.name === 'digiconsent_settings[logo_url]') {
                    slot('logo').src = field.value;
                }
            });
        },

        // The button that saves is quiet until a field changes, and leaving asks before changes are lost.
        initSaveBar: function() {
            const form = document.querySelector('[data-digiconsent-form]');
            const button = form && form.querySelector('[data-save-button]');
            if (!button) {
                return;
            }

            const status = form.querySelector('[data-save-status]');
            let changed = false;

            const mark = event => {
                if (changed || (event && event.target && event.target.type === 'file')) {
                    return;
                }
                changed = true;
                button.disabled = false;
                status.textContent = i18n.changes;
            };

            button.disabled = true;
            form.addEventListener('input', mark);
            form.addEventListener('change', mark);
            this.markChanged = mark;

            // The rich text editor of a category description changes outside the form events.
            if (window.tinymce) {
                window.tinymce.on('AddEditor', ({ editor }) => editor.on('input change', mark));
            }

            form.addEventListener('submit', () => {
                changed = false;
            });

            window.addEventListener('beforeunload', event => {
                if (changed) {
                    event.preventDefault();
                    event.returnValue = '';
                }
            });
        },

        initExportImport: function() {
            const exportButton = document.getElementById('digiconsent-export-settings');
            const importButton = document.getElementById('digiconsent-import-settings');
            const importFile = document.getElementById('digiconsent-import-file');

            if (exportButton) {
                exportButton.addEventListener('click', () => this.exportSettings());
            }

            if (importButton && importFile) {
                importButton.addEventListener('click', () => importFile.click());
                importFile.addEventListener('change', () => {
                    if (importFile.files[0]) {
                        this.importSettings(importFile.files[0]);
                    }
                });
            }
        },

        post: function(action, data = {}) {
            const formData = new FormData();
            formData.append('action', action);
            formData.append('nonce', window.digiconsentAdmin.nonce);
            Object.keys(data).forEach(key => formData.append(key, data[key]));

            return fetch(window.digiconsentAdmin.ajaxUrl, { method: 'POST', body: formData }).then(response => response.json());
        },

        exportSettings: function() {
            this.post('digiconsent_export_settings')
                .then(data => {
                    if (!data.success) {
                        throw new Error();
                    }
                    const url = URL.createObjectURL(new Blob([JSON.stringify(data.data, null, 2)], { type: 'application/json' }));
                    const link = document.createElement('a');
                    link.href = url;
                    link.download = 'digiconsent-settings-' + new Date().toISOString().split('T')[0] + '.json';
                    link.click();
                    URL.revokeObjectURL(url);
                })
                .catch(() => this.showNotice('error', i18n.exportFailed));
        },

        importSettings: function(file) {
            const status = document.querySelector('[data-import-status]');
            const say = (text, type) => {
                if (status) {
                    status.textContent = text;
                } else {
                    this.showNotice(type, text);
                }
            };

            file.text()
                .then(text => {
                    JSON.parse(text);
                    return this.post('digiconsent_import_settings', { import_data: text });
                })
                .then(data => {
                    if (!data.success) {
                        say((data.data && data.data.message) || i18n.importFailed, 'error');
                        return;
                    }
                    say(data.data.message, 'success');
                    setTimeout(() => window.location.reload(), 1800);
                })
                .catch(() => say(i18n.badFile, 'error'));
        },

        showNotice: function(type, message) {
            const notice = document.createElement('div');
            notice.className = 'digiconsent-notice' + (type === 'error' ? ' is-error' : '');
            notice.setAttribute('role', type === 'error' ? 'alert' : 'status');
            notice.textContent = message;

            const header = document.querySelector('.digiconsent-admin-wrap .wp-header-end');
            if (header) {
                header.after(notice);
                setTimeout(() => notice.remove(), 5000);
            }
        },

        // Copy a shortcode or an address shown in an output.
        initCopy: function() {
            document.querySelectorAll('[data-copy]').forEach(button => {
                button.addEventListener('click', () => {
                    const source = document.getElementById(button.dataset.copy);
                    navigator.clipboard.writeText(source.textContent.trim()).then(() => {
                        button.textContent = i18n.copied;
                        setTimeout(() => {
                            button.textContent = i18n.copy;
                        }, 1600);
                    });
                });
            });
        },

        initMediaUploader: function() {
            if (typeof wp === 'undefined' || !wp.media) {
                return;
            }

            const setImage = (button, url) => {
                const input = document.getElementById(button.dataset.target);
                const preview = document.getElementById(button.dataset.preview);
                input.value = url;
                preview.replaceChildren();
                if (url) {
                    const image = document.createElement('img');
                    image.src = url;
                    image.alt = '';
                    preview.appendChild(image);
                }
                input.dispatchEvent(new Event('change', { bubbles: true }));
            };

            document.querySelectorAll('.digiconsent-upload-media-btn').forEach(button => {
                button.addEventListener('click', () => {
                    const frame = wp.media({
                        title: i18n.chooseImage,
                        button: { text: i18n.useImage },
                        multiple: false,
                        library: { type: button.dataset.type || 'image' }
                    });
                    frame.on('select', () => setImage(button, frame.state().get('selection').first().toJSON().url));
                    frame.open();
                });
            });

            document.querySelectorAll('.digiconsent-reset-media-btn').forEach(button => {
                button.addEventListener('click', () => setImage(button, button.dataset.default || ''));
            });
        },

        initScriptTabs: function() {
            document.querySelectorAll('[data-script-tabs]').forEach(group => {
                group.querySelectorAll('input[type="radio"]').forEach(radio => {
                    radio.addEventListener('change', () => {
                        group.parentElement.querySelectorAll('[data-script-pane]').forEach(pane => {
                            pane.hidden = pane.dataset.scriptPane !== radio.value;
                            const editor = pane.querySelector('.CodeMirror');
                            if (!pane.hidden && editor && editor.CodeMirror) {
                                editor.CodeMirror.refresh();
                            }
                        });
                    });
                });
            });
        },

        initCodeEditors: function() {
            if (typeof wp === 'undefined' || !wp.codeEditor) {
                return;
            }

            document.querySelectorAll('.digiconsent-code-editor').forEach(textarea => {
                const settings = Object.assign({}, wp.codeEditor.defaultSettings || {});
                settings.codemirror = Object.assign({}, settings.codemirror || {}, {
                    mode: 'htmlmixed',
                    lineNumbers: true,
                    lineWrapping: true,
                    indentUnit: 2,
                    tabSize: 2
                });
                const editor = wp.codeEditor.initialize(textarea, settings);
                editor.codemirror.on('change', () => {
                    editor.codemirror.save();
                    if (this.markChanged) {
                        this.markChanged();
                    }
                });
            });
        },

        // Kept for DigiConsent Pro 1.0, which calls it after adding a location rule.
        initTooltips: function() {},

        initAnalytics: function() {
            if (typeof Chart === 'undefined' || !document.getElementById('digiconsent-analytics-chart')) {
                return;
            }

            Chart.defaults.font.family = getComputedStyle(document.querySelector('.digiconsent-admin-wrap')).fontFamily;
            Chart.defaults.font.size = 12;
            Chart.defaults.color = '#66726f';

            this.loadAnalytics();
            this.initAnalyticsFilters();
        },

        rangeData: function(action) {
            const formData = new FormData();
            formData.append('action', action);
            formData.append('nonce', window.digiconsentAdmin.nonce);
            formData.append('days', this.range.days || 30);
            if (this.range.start) {
                formData.append('start', this.range.start);
                formData.append('end', this.range.end);
            }
            return formData;
        },

        initAnalyticsFilters: function() {
            const select = document.getElementById('digiconsent-date-range');
            const custom = document.querySelector('.digiconsent-custom-date-range');
            const apply = document.getElementById('digiconsent-apply-custom-range');
            const exportButton = document.getElementById('digiconsent-export-analytics');

            if (select) {
                select.addEventListener('change', () => {
                    custom.hidden = select.value !== 'custom';
                    if (select.value !== 'custom') {
                        this.range = { days: parseInt(select.value, 10) };
                        this.updateSummaryLabels(select.options[select.selectedIndex].text);
                        this.loadAnalytics();
                    }
                });
            }

            if (apply) {
                apply.addEventListener('click', () => {
                    const start = document.getElementById('digiconsent-start-date').value;
                    const end = document.getElementById('digiconsent-end-date').value;
                    if (!start || !end) {
                        return;
                    }
                    this.range = { start, end };
                    this.updateSummaryLabels(`${start} → ${end}`);
                    this.loadAnalytics();
                });
            }

            if (exportButton) {
                exportButton.addEventListener('click', () => this.exportAnalytics());
            }
        },

        loadAnalytics: function() {
            fetch(window.digiconsentAdmin.ajaxUrl, { method: 'POST', body: this.rangeData('digiconsent_get_analytics') })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        this.updateSummaryStats(data.data.summary);
                        this.renderCharts(data.data);
                    }
                });
        },

        updateSummaryStats: function(summary) {
            const stats = document.querySelectorAll('.digiconsent-stat-number');
            if (stats.length >= 4) {
                stats[0].textContent = summary.total_views.toLocaleString();
                stats[1].textContent = summary.total_accepts.toLocaleString();
                stats[2].textContent = summary.total_rejects.toLocaleString();
                stats[3].textContent = summary.acceptance_rate.toFixed(1) + '%';
            }
        },

        updateSummaryLabels: function(text) {
            document.querySelectorAll('.digiconsent-stat-label').forEach(label => {
                label.textContent = text;
            });
        },

        renderCharts: function(data) {
            if (typeof Chart === 'undefined') return;

            const chartCanvas = document.getElementById('digiconsent-analytics-chart');
            const categoryCanvas = document.getElementById('digiconsent-category-chart');
            const rateCanvas = document.getElementById('digiconsent-rate-chart');
            const deviceCanvas = document.getElementById('digiconsent-device-chart');
            const geoCanvas = document.getElementById('digiconsent-geo-chart');

            if (chartCanvas) {
                if (this.trendChart) {
                    this.trendChart.destroy();
                }
                this.trendChart = this.renderTrendChart(chartCanvas, data);
            }

            if (categoryCanvas) {
                if (this.categoryChart) {
                    this.categoryChart.destroy();
                }
                this.categoryChart = this.renderCategoryChart(categoryCanvas, data);
            }

            if (rateCanvas) {
                if (this.rateChart) {
                    this.rateChart.destroy();
                }
                this.rateChart = this.renderRateChart(rateCanvas, data);
            }

            if (deviceCanvas) {
                if (this.deviceChart) {
                    this.deviceChart.destroy();
                }
                this.deviceChart = this.renderDeviceChart(deviceCanvas, data);
            }

            if (geoCanvas && data.geo) {
                if (this.geoChart) {
                    this.geoChart.destroy();
                }
                this.geoChart = this.renderGeoChart(geoCanvas, data);
            }
        },

        renderTrendChart: function(canvas, data) {
            const i18n = window.digiconsentAdmin.i18n;
            const line = (label, values, color) => ({
                label,
                data: values,
                borderColor: color,
                backgroundColor: color,
                borderWidth: 2,
                pointRadius: 0,
                pointHoverRadius: 4,
                tension: 0.3,
                fill: false
            });

            return new Chart(canvas, {
                type: 'line',
                data: {
                    labels: data.labels,
                    datasets: [
                        line(i18n.views, data.datasets.views, '#9aa5a2'),
                        line(i18n.accepted, data.datasets.accepts, '#2b8262'),
                        line(i18n.rejected, data.datasets.rejects, '#c62828')
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: { mode: 'index', intersect: false },
                    plugins: { legend: { position: 'top', align: 'end', labels: { boxWidth: 10, boxHeight: 10 } } },
                    scales: {
                        x: { grid: { display: false } },
                        y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: '#f0f3f2' } }
                    }
                }
            });
        },

        renderCategoryChart: function(canvas, data) {
            const categoryData = data.categories;
            const totalAnalytics = categoryData.analytics.reduce((a, b) => a + b, 0);
            const totalMarketing = categoryData.marketing.reduce((a, b) => a + b, 0);
            const totalFunctional = categoryData.functional.reduce((a, b) => a + b, 0);

            return new Chart(canvas, {
                type: 'doughnut',
                data: {
                    labels: ['Analytics', 'Marketing', 'Functional'],
                    datasets: [{
                        data: [totalAnalytics, totalMarketing, totalFunctional],
                        backgroundColor: [
                            'rgba(31, 107, 80, 0.9)',
                            'rgba(43, 130, 98, 0.65)',
                            'rgba(140, 196, 174, 0.9)'
                        ],
                        borderColor: [
                            '#1f6b50',
                            '#2b8262',
                            '#8cc4ae'
                        ],
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    const label = context.label || '';
                                    const value = context.parsed || 0;
                                    const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                    const percentage = total > 0 ? ((value / total) * 100).toFixed(1) : 0;
                                    return `${label}: ${value} (${percentage}%)`;
                                }
                            }
                        }
                    }
                }
            });
        },

        renderRateChart: function(canvas, data) {
            const summary = data.summary;

            return new Chart(canvas, {
                type: 'bar',
                data: {
                    labels: ['Acceptance Rate', 'Rejection Rate'],
                    datasets: [{
                        label: 'Rate (%)',
                        data: [summary.acceptance_rate, summary.rejection_rate],
                        backgroundColor: [
                            'rgba(43, 130, 98, 0.85)',
                            'rgba(198, 40, 40, 0.75)'
                        ],
                        borderColor: [
                            '#2b8262',
                            '#c62828'
                        ],
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return context.parsed.y.toFixed(1) + '%';
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            max: 100,
                            ticks: {
                                callback: function(value) {
                                    return value + '%';
                                }
                            }
                        }
                    }
                }
            });
        },

        renderDeviceChart: function(canvas, data) {
            const deviceData = data.devices || [];
            const labels = [];
            const consents = [];
            const accepts = [];
            const acceptanceRates = [];

            deviceData.forEach(device => {
                const deviceName = device.device.charAt(0).toUpperCase() + device.device.slice(1);
                labels.push(deviceName);
                consents.push(parseInt(device.total_consents));
                accepts.push(parseInt(device.accepts));
                const rate = device.total_consents > 0 ? ((device.accepts / device.total_consents) * 100).toFixed(1) : 0;
                acceptanceRates.push(parseFloat(rate));
            });

            return new Chart(canvas, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Total Consents',
                        data: consents,
                        backgroundColor: 'rgba(31, 107, 80, 0.9)',
                        borderColor: '#1f6b50',
                        borderWidth: 2
                    }, {
                        label: 'Accepts',
                        data: accepts,
                        backgroundColor: 'rgba(43, 130, 98, 0.85)',
                        borderColor: '#2b8262',
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'top',
                        },
                        tooltip: {
                            callbacks: {
                                afterLabel: function(context) {
                                    const index = context.dataIndex;
                                    return 'Acceptance Rate: ' + acceptanceRates[index] + '%';
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                precision: 0
                            }
                        }
                    }
                }
            });
        },

        renderGeoChart: function(canvas, data) {
            const geoData = data.geo || [];
            const labels = [];
            const consents = [];
            const accepts = [];
            const rejects = [];

            const countryNames = {
                // Major countries
                'US': 'United States', 'GB': 'United Kingdom', 'FR': 'France', 'DE': 'Germany',
                'IT': 'Italy', 'ES': 'Spain', 'CA': 'Canada', 'AU': 'Australia', 'JP': 'Japan',
                'CN': 'China', 'IN': 'India', 'BR': 'Brazil', 'MX': 'Mexico', 'RU': 'Russia',
                'KR': 'South Korea', 'ID': 'Indonesia', 'TR': 'Turkey', 'SA': 'Saudi Arabia',
                'AR': 'Argentina', 'ZA': 'South Africa', 'EG': 'Egypt', 'TH': 'Thailand',
                'PH': 'Philippines', 'VN': 'Vietnam', 'PK': 'Pakistan', 'BD': 'Bangladesh',
                'NG': 'Nigeria', 'MY': 'Malaysia', 'SG': 'Singapore', 'IL': 'Israel',
                // European Union
                'NL': 'Netherlands', 'BE': 'Belgium', 'SE': 'Sweden', 'NO': 'Norway',
                'DK': 'Denmark', 'FI': 'Finland', 'PL': 'Poland', 'CH': 'Switzerland',
                'AT': 'Austria', 'IE': 'Ireland', 'PT': 'Portugal', 'GR': 'Greece',
                'CZ': 'Czech Republic', 'RO': 'Romania', 'HU': 'Hungary', 'BG': 'Bulgaria',
                'SK': 'Slovakia', 'HR': 'Croatia', 'LT': 'Lithuania', 'LV': 'Latvia',
                'EE': 'Estonia', 'SI': 'Slovenia', 'CY': 'Cyprus', 'LU': 'Luxembourg',
                'MT': 'Malta',
                // Latin America
                'PE': 'Peru', 'CL': 'Chile', 'CO': 'Colombia', 'VE': 'Venezuela',
                'EC': 'Ecuador', 'BO': 'Bolivia', 'PY': 'Paraguay', 'UY': 'Uruguay',
                'CR': 'Costa Rica', 'PA': 'Panama', 'GT': 'Guatemala', 'DO': 'Dominican Republic',
                // Middle East & Africa
                'AE': 'United Arab Emirates', 'QA': 'Qatar', 'KW': 'Kuwait', 'OM': 'Oman',
                'JO': 'Jordan', 'LB': 'Lebanon', 'MA': 'Morocco', 'TN': 'Tunisia',
                'KE': 'Kenya', 'GH': 'Ghana', 'ET': 'Ethiopia', 'UG': 'Uganda',
                // Asia Pacific
                'NZ': 'New Zealand', 'HK': 'Hong Kong', 'TW': 'Taiwan', 'MM': 'Myanmar',
                'KH': 'Cambodia', 'LA': 'Laos', 'NP': 'Nepal', 'LK': 'Sri Lanka',
                'KZ': 'Kazakhstan', 'UZ': 'Uzbekistan', 'MN': 'Mongolia'
            };

            geoData.forEach(geo => {
                const countryLabel = countryNames[geo.country] || geo.country;
                labels.push(countryLabel);
                consents.push(parseInt(geo.total_consents));
                accepts.push(parseInt(geo.accepts));
                rejects.push(parseInt(geo.rejects));
            });

            return new Chart(canvas, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Accepts',
                        data: accepts,
                        backgroundColor: 'rgba(43, 130, 98, 0.85)',
                        borderColor: '#2b8262',
                        borderWidth: 2
                    }, {
                        label: 'Rejects',
                        data: rejects,
                        backgroundColor: 'rgba(198, 40, 40, 0.75)',
                        borderColor: '#c62828',
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    indexAxis: 'y',
                    plugins: {
                        legend: {
                            position: 'top',
                        },
                        tooltip: {
                            callbacks: {
                                footer: function(items) {
                                    const index = items[0].dataIndex;
                                    const total = consents[index];
                                    const acceptCount = accepts[index];
                                    const rate = total > 0 ? ((acceptCount / total) * 100).toFixed(1) : 0;
                                    return 'Total: ' + total + '\nAcceptance Rate: ' + rate + '%';
                                }
                            }
                        }
                    },
                    scales: {
                        x: {
                            beginAtZero: true,
                            stacked: true,
                            ticks: {
                                precision: 0
                            }
                        },
                        y: {
                            stacked: true
                        }
                    }
                }
            });
        },

        exportAnalytics: function() {
            const formData = this.rangeData('digiconsent_export_analytics');

            fetch(window.digiconsentAdmin.ajaxUrl, { method: 'POST', body: formData })
                .then(response => response.json())
                .then(data => {
                    if (!data.success) {
                        throw new Error();
                    }
                    const url = URL.createObjectURL(new Blob([data.data.csv], { type: 'text/csv;charset=utf-8;' }));
                    const link = document.createElement('a');
                    link.href = url;
                    link.download = `digiconsent-statistics-${new Date().toISOString().split('T')[0]}.csv`;
                    link.click();
                    URL.revokeObjectURL(url);
                })
                .catch(() => DigiConsentAdmin.showNotice('error', window.digiconsentAdmin.i18n.exportFailed));
        }
    };

    // DigiConsent Pro reads this object.
    window.DigiConsentAdmin = DigiConsentAdmin;

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', () => DigiConsentAdmin.init());
    } else {
        DigiConsentAdmin.init();
    }
})();
