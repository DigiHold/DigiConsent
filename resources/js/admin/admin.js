(function() {
    'use strict';

    const DigiConsentAdmin = {
        init: function() {
            this.initToggleSwitches();
            this.initColorPicker();
            this.initColorTabs();
            this.initFormHandlers();
            this.initExportImport();
            this.initAnalytics();
            this.initScriptTabs();
            this.initCodeEditors();
            this.initConditionalFields();
            this.initMediaUploader();
            this.initTooltips();
            this.initShortcodeCopy();
        },

        initToggleSwitches: function() {
            const toggleSwitches = document.querySelectorAll('.digiconsent-toggle-switch input[type="checkbox"]');
            toggleSwitches.forEach(checkbox => {
                if (!checkbox.nextElementSibling || !checkbox.nextElementSibling.classList.contains('digiconsent-toggle-slider')) {
                    const slider = document.createElement('span');
                    slider.className = 'digiconsent-toggle-slider';
                    checkbox.parentNode.appendChild(slider);
                }
            });
        },

        initColorPicker: function() {
            // Check if Coloris is loaded (enqueued separately)
            if (typeof Coloris === 'undefined') {
                console.error('Coloris is not loaded');
                return;
            }

            // Initialize Coloris with global settings
            Coloris({
                theme: 'pill',
                formatToggle: true,
                format: 'hex',
                swatches: [
                    '#3ca47d',
                    '#1e40af',
                    '#dc2626',
                    '#059669',
                    '#7c3aed',
                    '#ea580c',
                    '#0891b2',
                    '#4f46e5',
                    '#be185d',
                    '#000000',
                    '#ffffff',
                    '#64748b'
                ]
            });

            // Set up alpha channel for inputs that need it
            const colorInputs = document.querySelectorAll('.digiconsent-color-picker');
            colorInputs.forEach(input => {
                const alphaEnabled = input.dataset.alphaEnabled === 'true';
                if (alphaEnabled) {
                    input.setAttribute('data-coloris-alpha', 'true');
                }
            });

            // Handle reset buttons
            const resetButtons = document.querySelectorAll('.digiconsent-coloris-reset');
            resetButtons.forEach(resetButton => {
                const wrapper = resetButton.closest('.digiconsent-coloris-wrapper');
                const input = wrapper.querySelector('.digiconsent-color-picker');
                const defaultColor = input.dataset.defaultColor || '#000000';
                const clrField = wrapper.querySelector('.clr-field');

                // Show reset button if color differs from default
                resetButton.style.display = input.value.toLowerCase() !== defaultColor.toLowerCase() ? 'inline-flex' : 'none';

                // Update reset button visibility and preview color on color change
                input.addEventListener('input', () => {
                    resetButton.style.display = input.value.toLowerCase() !== defaultColor.toLowerCase() ? 'inline-flex' : 'none';
                    clrField.style.color = input.value;
                });

                // Reset button click handler
                resetButton.addEventListener('click', (e) => {
                    e.preventDefault();
                    input.value = defaultColor;
                    clrField.style.color = defaultColor;
                    input.dispatchEvent(new Event('input', { bubbles: true }));
                    resetButton.style.display = 'none';
                });
            });
        },

        initColorTabs: function() {
            const tabButtons = document.querySelectorAll('.digiconsent-color-tab-btn');

            tabButtons.forEach(button => {
                button.addEventListener('click', function(e) {
                    e.preventDefault();
                    const targetPane = this.getAttribute('data-target');
                    const parentTabs = this.closest('.digiconsent-button-color-tabs');

                    // Remove active class from all buttons in this group
                    parentTabs.querySelectorAll('.digiconsent-color-tab-btn').forEach(btn => {
                        btn.classList.remove('active');
                    });

                    // Add active class to clicked button
                    this.classList.add('active');

                    // Hide all panes in this group
                    parentTabs.querySelectorAll('.digiconsent-color-tab-pane').forEach(pane => {
                        pane.classList.remove('active');
                    });

                    // Show target pane
                    const pane = parentTabs.querySelector(`.digiconsent-color-tab-pane[data-pane="${targetPane}"]`);
                    if (pane) {
                        pane.classList.add('active');
                    }
                });
            });
        },

        initFormHandlers: function() {
            // No need to intercept form submission - let WordPress handle it natively
            // Forms submit to either options.php (Settings API) or admin-post.php (custom handler)
        },

        saveSettings: function(settings) {
            const formData = new FormData();
            formData.append('action', 'digiconsent_save_settings');
            formData.append('nonce', window.digiconsentAdmin.nonce);
            formData.append('settings', JSON.stringify(settings));

            fetch(window.digiconsentAdmin.ajaxUrl, {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    DigiConsentAdmin.showNotice('success', data.data.message || 'Settings saved successfully!');
                } else {
                    DigiConsentAdmin.showNotice('error', data.data.message || 'Failed to save settings.');
                }
            })
            .catch(() => {
                DigiConsentAdmin.showNotice('error', 'An error occurred while saving settings.');
            });
        },

        initExportImport: function() {
            const exportBtn = document.getElementById('digiconsent-export-settings');
            if (exportBtn) {
                exportBtn.addEventListener('click', (e) => {
                    e.preventDefault();
                    DigiConsentAdmin.exportSettings();
                });
            }

            const importBtn = document.getElementById('digiconsent-import-settings');
            if (importBtn) {
                importBtn.addEventListener('click', (e) => {
                    e.preventDefault();
                    document.getElementById('digiconsent-import-file').click();
                });
            }

            const importFile = document.getElementById('digiconsent-import-file');
            if (importFile) {
                importFile.addEventListener('change', (e) => {
                    const file = e.target.files[0];
                    if (file) {
                        DigiConsentAdmin.importSettings(file);
                    }
                });
            }
        },

        exportSettings: function() {
            const formData = new FormData();
            formData.append('action', 'digiconsent_export_settings');
            formData.append('nonce', window.digiconsentAdmin.nonce);

            fetch(window.digiconsentAdmin.ajaxUrl, {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const dataStr = JSON.stringify(data.data, null, 2);
                    const dataBlob = new Blob([dataStr], {type: 'application/json'});
                    const url = URL.createObjectURL(dataBlob);
                    const link = document.createElement('a');
                    link.href = url;
                    link.download = 'digiconsent-settings-' + new Date().toISOString().split('T')[0] + '.json';
                    link.click();
                    URL.revokeObjectURL(url);

                    DigiConsentAdmin.showNotice('success', 'Settings exported successfully!');
                }
            })
            .catch(() => {
                DigiConsentAdmin.showNotice('error', 'Failed to export settings.');
            });
        },

        importSettings: function(file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                try {
                    const importData = JSON.parse(e.target.result);

                    const formData = new FormData();
                    formData.append('action', 'digiconsent_import_settings');
                    formData.append('nonce', window.digiconsentAdmin.nonce);
                    formData.append('import_data', JSON.stringify(importData));

                    fetch(window.digiconsentAdmin.ajaxUrl, {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            DigiConsentAdmin.showNotice('success', data.data.message || 'Settings imported successfully!');
                            setTimeout(() => {
                                window.location.reload();
                            }, 2500);
                        } else {
                            DigiConsentAdmin.showNotice('error', data.data.message || 'Failed to import settings.');
                        }
                    })
                    .catch(() => {
                        DigiConsentAdmin.showNotice('error', 'An error occurred while importing settings.');
                    });
                } catch (error) {
                    DigiConsentAdmin.showNotice('error', 'Invalid import file format.');
                }
            };
            reader.readAsText(file);
        },

        initAnalytics: function() {
            if (typeof Chart === 'undefined') return;

            const chartCanvas = document.getElementById('digiconsent-analytics-chart');
            if (!chartCanvas) return;

            this.loadAnalytics(30);
            this.initAnalyticsFilters();
        },

        initAnalyticsFilters: function() {
            const dateRangeSelect = document.getElementById('digiconsent-date-range');
            const customRangeDiv = document.querySelector('.digiconsent-custom-date-range');
            const applyCustomBtn = document.getElementById('digiconsent-apply-custom-range');
            const exportBtn = document.getElementById('digiconsent-export-analytics');

            if (dateRangeSelect) {
                dateRangeSelect.addEventListener('change', (e) => {
                    const value = e.target.value;

                    if (value === 'custom') {
                        customRangeDiv.style.display = 'flex';
                    } else {
                        customRangeDiv.style.display = 'none';
                        this.loadAnalytics(parseInt(value));
                        this.updateSummaryLabels(value);
                    }
                });
            }

            if (applyCustomBtn) {
                applyCustomBtn.addEventListener('click', () => {
                    const startDate = document.getElementById('digiconsent-start-date').value;
                    const endDate = document.getElementById('digiconsent-end-date').value;

                    if (!startDate || !endDate) {
                        this.showNotice('error', 'Please select both start and end dates.');
                        return;
                    }

                    const start = new Date(startDate);
                    const end = new Date(endDate);
                    const days = Math.ceil((end - start) / (1000 * 60 * 60 * 24));

                    if (days < 1) {
                        this.showNotice('error', 'End date must be after start date.');
                        return;
                    }

                    this.loadAnalytics(days);
                    this.updateSummaryLabels('custom', days);
                });
            }

            if (exportBtn) {
                exportBtn.addEventListener('click', () => {
                    this.exportAnalytics();
                });
            }
        },

        loadAnalytics: function(days) {
            const formData = new FormData();
            formData.append('action', 'digiconsent_get_analytics');
            formData.append('nonce', window.digiconsentAdmin.nonce);
            formData.append('days', days);

            fetch(window.digiconsentAdmin.ajaxUrl, {
                method: 'POST',
                body: formData
            })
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

        updateSummaryLabels: function(range, customDays = null) {
            const labels = document.querySelectorAll('.digiconsent-stat-label');
            let labelText = 'Last 30 days';

            if (range === 'custom' && customDays) {
                labelText = `Last ${customDays} days`;
            } else if (range === '7') {
                labelText = 'Last 7 days';
            } else if (range === '30') {
                labelText = 'Last 30 days';
            } else if (range === '90') {
                labelText = 'Last 90 days';
            } else if (range === '180') {
                labelText = 'Last 6 months';
            } else if (range === '365') {
                labelText = 'Last year';
            }

            labels.forEach(label => {
                label.textContent = labelText;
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
            return new Chart(canvas, {
                type: 'line',
                data: {
                    labels: data.labels,
                    datasets: [
                        {
                            label: 'Views',
                            data: data.datasets.views,
                            borderColor: '#6366f1',
                            backgroundColor: 'rgba(99, 102, 241, 0.1)',
                            tension: 0.4,
                            fill: true
                        },
                        {
                            label: 'Accepts',
                            data: data.datasets.accepts,
                            borderColor: '#10b981',
                            backgroundColor: 'rgba(16, 185, 129, 0.1)',
                            tension: 0.4,
                            fill: true
                        },
                        {
                            label: 'Rejects',
                            data: data.datasets.rejects,
                            borderColor: '#ef4444',
                            backgroundColor: 'rgba(239, 68, 68, 0.1)',
                            tension: 0.4,
                            fill: true
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'top',
                        },
                        tooltip: {
                            mode: 'index',
                            intersect: false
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
                            'rgba(99, 102, 241, 0.8)',
                            'rgba(245, 158, 11, 0.8)',
                            'rgba(168, 85, 247, 0.8)'
                        ],
                        borderColor: [
                            '#6366f1',
                            '#f59e0b',
                            '#a855f7'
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
                            'rgba(16, 185, 129, 0.8)',
                            'rgba(239, 68, 68, 0.8)'
                        ],
                        borderColor: [
                            '#10b981',
                            '#ef4444'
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
                        backgroundColor: 'rgba(99, 102, 241, 0.8)',
                        borderColor: '#6366f1',
                        borderWidth: 2
                    }, {
                        label: 'Accepts',
                        data: accepts,
                        backgroundColor: 'rgba(16, 185, 129, 0.8)',
                        borderColor: '#10b981',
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
                        backgroundColor: 'rgba(16, 185, 129, 0.8)',
                        borderColor: '#10b981',
                        borderWidth: 2
                    }, {
                        label: 'Rejects',
                        data: rejects,
                        backgroundColor: 'rgba(239, 68, 68, 0.8)',
                        borderColor: '#ef4444',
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
            const dateRangeSelect = document.getElementById('digiconsent-date-range');
            const days = dateRangeSelect ? dateRangeSelect.value : '30';

            const formData = new FormData();
            formData.append('action', 'digiconsent_export_analytics');
            formData.append('nonce', window.digiconsentAdmin.nonce);
            formData.append('days', days === 'custom' ? '30' : days);

            fetch(window.digiconsentAdmin.ajaxUrl, {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const csvContent = data.data.csv;
                    const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
                    const link = document.createElement('a');
                    const url = URL.createObjectURL(blob);

                    link.setAttribute('href', url);
                    link.setAttribute('download', `digiconsent-analytics-${new Date().toISOString().split('T')[0]}.csv`);
                    link.style.visibility = 'hidden';

                    document.body.appendChild(link);
                    link.click();
                    document.body.removeChild(link);

                    this.showNotice('success', 'Analytics exported successfully!');
                } else {
                    this.showNotice('error', 'Failed to export analytics.');
                }
            })
            .catch(() => {
                this.showNotice('error', 'An error occurred while exporting analytics.');
            });
        },

        showNotice: function(type, message) {
            const noticeClass = 'digiconsent-notice-' + type;
            const notice = document.createElement('div');
            notice.className = 'digiconsent-notice ' + noticeClass;
            notice.textContent = message;

            const adminWrap = document.querySelector('.digiconsent-admin-wrap');
            if (adminWrap) {
                adminWrap.insertBefore(notice, adminWrap.firstChild);

                setTimeout(() => {
                    notice.style.transition = 'opacity 0.4s';
                    notice.style.opacity = '0';
                    setTimeout(() => {
                        notice.remove();
                    }, 400);
                }, 3000);
            }
        },

        initScriptTabs: function() {
            const tabButtons = document.querySelectorAll('.digiconsent-script-tab-btn');
            const tabPanes = document.querySelectorAll('.digiconsent-script-tab-pane');

            tabButtons.forEach(button => {
                button.addEventListener('click', (e) => {
                    e.preventDefault();
                    const tabName = button.getAttribute('data-tab');

                    tabButtons.forEach(btn => btn.classList.remove('active'));
                    tabPanes.forEach(pane => pane.classList.remove('active'));

                    button.classList.add('active');
                    const activePane = document.querySelector(`.digiconsent-script-tab-pane[data-pane="${tabName}"]`);
                    if (activePane) {
                        activePane.classList.add('active');

                        // Refresh CodeMirror editor in the active pane
                        const textarea = activePane.querySelector('.digiconsent-code-editor');
                        if (textarea && textarea.nextSibling && textarea.nextSibling.CodeMirror) {
                            setTimeout(() => {
                                textarea.nextSibling.CodeMirror.refresh();
                            }, 10);
                        }
                    }
                });
            });
        },

        initCodeEditors: function() {
            if (typeof wp === 'undefined' || typeof wp.codeEditor === 'undefined') {
                return;
            }

            const codeEditors = document.querySelectorAll('.digiconsent-code-editor');
            codeEditors.forEach(textarea => {
                const editorSettings = wp.codeEditor.defaultSettings ? Object.assign({}, wp.codeEditor.defaultSettings) : {};
                editorSettings.codemirror = Object.assign(
                    {},
                    editorSettings.codemirror || {},
                    {
                        mode: 'htmlmixed',
                        lineNumbers: true,
                        lineWrapping: true,
                        indentUnit: 2,
                        tabSize: 2,
                        theme: 'default',
                        autoCloseTags: true,
                        matchBrackets: true,
                        autoCloseBrackets: true,
                        lint: true,
                        gutters: ['CodeMirror-lint-markers'],
                        extraKeys: {
                            'Ctrl-Space': 'autocomplete',
                            'Ctrl-/': 'toggleComment',
                            'Cmd-/': 'toggleComment'
                        }
                    }
                );

                wp.codeEditor.initialize(textarea, editorSettings);
            });
        },

        initConditionalFields: function(container = null) {
            const scope = container || document;
            const conditionalFields = scope.querySelectorAll('.digiconsent-form-row[data-show-when], .digiconsent-form-section[data-show-when]');

            if (conditionalFields.length === 0) {
                return;
            }

            const checkConditionalVisibility = () => {
                conditionalFields.forEach(field => {
                    const showWhen = field.dataset.showWhen;
                    const showValue = field.dataset.showValue;

                    let triggerInput = null;
                    let shouldShow = false;
                    let isHandled = false;

                    const rule = field.closest('.digiconsent-location-rule');

                    if (rule && showWhen === 'target_type') {
                        isHandled = true;
                        triggerInput = rule.querySelector('.digiconsent-rule-target-type:checked');
                        shouldShow = triggerInput && triggerInput.value === showValue;
                    } else if (rule && showWhen === 'layout') {
                        isHandled = true;
                        triggerInput = rule.querySelector('.digiconsent-rule-layout:checked');
                        shouldShow = triggerInput && triggerInput.value === showValue;
                    }
                    // Skip location rule fields when checking global settings
                    else if (rule) {
                        return; // Don't touch fields inside location rules
                    }
                    else if (showWhen === 'layout') {
                        isHandled = true;
                        triggerInput = document.querySelector('input[name="digiconsent_settings[layout]"]:checked');
                        shouldShow = triggerInput && triggerInput.value === showValue;
                    } else if (showWhen === 'show_logo') {
                        isHandled = true;
                        triggerInput = document.querySelector('input[name="digiconsent_settings[show_logo]"]');
                        const isChecked = triggerInput && triggerInput.checked;
                        shouldShow = (showValue === '1' && isChecked) || (showValue === '0' && !isChecked);
                    } else if (showWhen === 'log_consent') {
                        isHandled = true;
                        triggerInput = document.querySelector('input[name="digiconsent_settings[log_consent]"]');
                        shouldShow = triggerInput && triggerInput.checked && showValue === '1';
                    } else if (showWhen === 'show_manage_button') {
                        isHandled = true;
                        triggerInput = document.querySelector('input[name="digiconsent_settings[show_manage_button]"]');
                        const isChecked = triggerInput && triggerInput.checked;
                        shouldShow = (showValue === '1' && isChecked) || (showValue === '0' && !isChecked);
                    } else if (showWhen === 'show_reject_button') {
                        isHandled = true;
                        triggerInput = document.querySelector('input[name="digiconsent_settings[show_reject_button]"]');
                        const isChecked = triggerInput && triggerInput.checked;
                        shouldShow = (showValue === '1' && isChecked) || (showValue === '0' && !isChecked);
                    } else if (showWhen === 'show_settings_button') {
                        isHandled = true;
                        triggerInput = document.querySelector('input[name="digiconsent_settings[show_settings_button]"]');
                        const isChecked = triggerInput && triggerInput.checked;
                        shouldShow = (showValue === '1' && isChecked) || (showValue === '0' && !isChecked);
                    } else if (showWhen === 'show_accept_button') {
                        isHandled = true;
                        triggerInput = document.querySelector('input[name="digiconsent_settings[show_accept_button]"]');
                        const isChecked = triggerInput && triggerInput.checked;
                        shouldShow = (showValue === '1' && isChecked) || (showValue === '0' && !isChecked);
                    } else if (showWhen === 'enable_iframe_blocker') {
                        isHandled = true;
                        triggerInput = document.querySelector('input[name="digiconsent_settings[enable_iframe_blocker]"]');
                        const isChecked = triggerInput && triggerInput.checked;
                        shouldShow = (showValue === '1' && isChecked) || (showValue === '0' && !isChecked);
                    } else if (showWhen === 'show_policy_changelog') {
                        isHandled = true;
                        triggerInput = document.querySelector('input[name="digiconsent_settings[show_policy_changelog]"]');
                        const isChecked = triggerInput && triggerInput.checked;
                        shouldShow = (showValue === '1' && isChecked) || (showValue === '0' && !isChecked);
                    } else if (showWhen === 'enable_geolocation') {
                        isHandled = true;
                        triggerInput = document.querySelector('input[name="digiconsent_settings[enable_geolocation]"]');
                        const isChecked = triggerInput && triggerInput.checked;
                        shouldShow = (showValue === '1' && isChecked) || (showValue === '0' && !isChecked);
                    } else if (showWhen === 'enable_gcm') {
                        isHandled = true;
                        triggerInput = document.querySelector('input[name="digiconsent_settings[enable_gcm]"]');
                        const isChecked = triggerInput && triggerInput.checked;
                        shouldShow = (showValue === '1' && isChecked) || (showValue === '0' && !isChecked);
                    } else if (showWhen === 'animation_type') {
                        isHandled = true;
                        triggerInput = document.querySelector('select[name="digiconsent_settings[animation_type]"]');
                        shouldShow = triggerInput && triggerInput.value !== showValue;
                    } else if (showWhen === 'privacy_policy_page') {
                        isHandled = true;
                        triggerInput = document.querySelector('select[name="digiconsent_settings[privacy_policy_page]"]');
                        shouldShow = triggerInput && triggerInput.value && triggerInput.value !== '0';
                    }

                    // Skip fields that are not handled by core plugin (e.g., Pro plugin fields)
                    if (!isHandled) {
                        return;
                    }

                    // Only modify the class if needed
                    const hasClass = field.classList.contains('digiconsent-field-visible');
                    if (shouldShow && !hasClass) {
                        field.classList.add('digiconsent-field-visible');
                    } else if (!shouldShow && hasClass) {
                        field.classList.remove('digiconsent-field-visible');
                    }
                });
            };

            if (!container) {
                const layoutInputs = document.querySelectorAll('input[name="digiconsent_settings[layout]"]');
                layoutInputs.forEach(input => {
                    input.addEventListener('change', checkConditionalVisibility);
                });

                const toggleInputs = document.querySelectorAll('input[type="checkbox"][name*="digiconsent_settings"]');
                toggleInputs.forEach(input => {
                    // Skip inputs inside location rules - they have their own handlers
                    if (!input.closest('.digiconsent-location-rule')) {
                        // Skip hero video options - they are dependent fields, not control fields
                        const name = input.getAttribute('name');
                        if (name && (name.includes('hero_video_loop') || name.includes('hero_video_show_sound_button'))) {
                            return;
                        }
                        input.addEventListener('change', checkConditionalVisibility);
                    }
                });

                const selectInputs = document.querySelectorAll('select[name*="digiconsent_settings"]');
                selectInputs.forEach(input => {
                    // Skip selects inside location rules - they have their own handlers
                    if (!input.closest('.digiconsent-location-rule')) {
                        input.addEventListener('change', checkConditionalVisibility);
                    }
                });
            } else {
                const ruleLayoutSelects = scope.querySelectorAll('.digiconsent-rule-layout');
                ruleLayoutSelects.forEach(select => {
                    select.addEventListener('change', checkConditionalVisibility);
                });

                const ruleTargetTypeInputs = scope.querySelectorAll('.digiconsent-rule-target-type');
                ruleTargetTypeInputs.forEach(input => {
                    input.addEventListener('change', checkConditionalVisibility);
                });
            }
        },

        initMediaUploader: function() {
            const uploadButtons = document.querySelectorAll('.digiconsent-upload-media-btn');
            const resetButtons = document.querySelectorAll('.digiconsent-reset-media-btn');

            if (!wp || !wp.media) {
                return;
            }

            uploadButtons.forEach(button => {
                button.addEventListener('click', function(e) {
                    e.preventDefault();

                    const targetInput = document.getElementById(this.dataset.target);
                    const previewContainer = document.getElementById(this.dataset.preview);

                    const mediaUploader = wp.media({
                        title: 'Select Logo',
                        button: {
                            text: 'Use this image'
                        },
                        multiple: false,
                        library: {
                            type: 'image'
                        }
                    });

                    mediaUploader.on('select', function() {
                        const attachment = mediaUploader.state().get('selection').first().toJSON();
                        targetInput.value = attachment.url;
                        previewContainer.innerHTML = `<img src="${attachment.url}" alt="Logo Preview" />`;
                    });

                    mediaUploader.open();
                });
            });

            resetButtons.forEach(button => {
                button.addEventListener('click', function(e) {
                    e.preventDefault();

                    const targetInput = document.getElementById(this.dataset.target);
                    const previewContainer = document.getElementById(this.dataset.preview);
                    const defaultUrl = this.dataset.default;

                    if (defaultUrl) {
                        targetInput.value = defaultUrl;
                        previewContainer.innerHTML = `<img src="${defaultUrl}" alt="Logo Preview" />`;
                    }
                });
            });
        },

        initTooltips: function() {
            const tooltipElements = document.querySelectorAll('.digiconsent-layout-preview[title]');

            // Create tooltip container
            let tooltipContainer = document.getElementById('digiconsent-tooltip');
            if (!tooltipContainer) {
                tooltipContainer = document.createElement('div');
                tooltipContainer.id = 'digiconsent-tooltip';
                tooltipContainer.className = 'digiconsent-tooltip';
                document.body.appendChild(tooltipContainer);
            }

            tooltipElements.forEach(element => {
                const tooltipText = element.getAttribute('title');

                // Remove title to prevent browser default tooltip
                element.removeAttribute('title');
                element.setAttribute('data-tooltip', tooltipText);

                element.addEventListener('mouseenter', function() {
                    showTooltip(this, tooltipText, tooltipContainer);
                });

                element.addEventListener('mouseleave', function() {
                    hideTooltip(tooltipContainer);
                });
            });

            function showTooltip(element, text, container) {
                container.textContent = text;
                container.classList.add('digiconsent-tooltip-visible');

                positionTooltip(element, container);
            }

            function positionTooltip(element, container) {
                const rect = element.getBoundingClientRect();
                const tooltipRect = container.getBoundingClientRect();
                const spacing = 8; // Space between element and tooltip

                // Calculate initial position (centered below element)
                let left = rect.left + (rect.width / 2) - (tooltipRect.width / 2);
                let top = rect.bottom + spacing;

                // Check if tooltip goes outside viewport on the right
                if (left + tooltipRect.width > window.innerWidth - 10) {
                    left = window.innerWidth - tooltipRect.width - 10;
                }

                // Check if tooltip goes outside viewport on the left
                if (left < 10) {
                    left = 10;
                }

                // Check if tooltip goes outside viewport at the bottom
                if (top + tooltipRect.height > window.innerHeight - 10) {
                    // Position above element instead
                    top = rect.top - tooltipRect.height - spacing;
                }

                container.style.left = left + 'px';
                container.style.top = top + 'px';
            }

            function hideTooltip(container) {
                container.classList.remove('digiconsent-tooltip-visible');
            }
        },

        initShortcodeCopy: function() {
            const copyButtons = document.querySelectorAll('.digiconsent-copy-shortcode');

            copyButtons.forEach(button => {
                button.addEventListener('click', async function(e) {
                    e.preventDefault();

                    const shortcode = this.dataset.shortcode;
                    const originalText = this.innerHTML;

                    try {
                        await navigator.clipboard.writeText(shortcode);

                        // Visual feedback
                        this.classList.add('copied');
                        this.innerHTML = '<span class="dashicons dashicons-yes"></span> Copied!';

                        setTimeout(() => {
                            this.classList.remove('copied');
                            this.innerHTML = originalText;
                        }, 2000);
                    } catch (err) {
                        // Fallback for older browsers
                        const textArea = document.createElement('textarea');
                        textArea.value = shortcode;
                        textArea.style.position = 'fixed';
                        textArea.style.left = '-9999px';
                        document.body.appendChild(textArea);
                        textArea.select();
                        document.execCommand('copy');
                        document.body.removeChild(textArea);

                        this.classList.add('copied');
                        this.innerHTML = '<span class="dashicons dashicons-yes"></span> Copied!';

                        setTimeout(() => {
                            this.classList.remove('copied');
                            this.innerHTML = originalText;
                        }, 2000);
                    }
                });
            });
        },

    };

    // Expose DigiConsentAdmin globally for access by Pro plugin
    window.DigiConsentAdmin = DigiConsentAdmin;

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', () => DigiConsentAdmin.init());
    } else {
        DigiConsentAdmin.init();
    }

})();
