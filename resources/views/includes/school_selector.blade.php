@php
    $selName = $fieldName ?? 'escuela_origen';
    $selCctName = $cctFieldName ?? 'escuela_cct';
    $selValue = old($selName, $selectedSchool ?? '');
    $selCctValue = old($selCctName, $selectedCct ?? '');
    $uid = $selectorUid ?? 'escuela_main';
    $isReq = isset($isRequired) ? (bool)$isRequired : true;
@endphp

<div class="school-selector-wrapper" id="wrapper_{{ $uid }}" data-initial-school="{{ $selValue }}" data-initial-cct="{{ $selCctValue }}" data-required="{{ $isReq ? '1' : '0' }}">
    <input type="hidden" name="{{ $selName }}" id="hidden_school_{{ $uid }}" value="{{ $selValue }}">
    <input type="hidden" name="{{ $selCctName }}" id="hidden_cct_{{ $uid }}" value="{{ $selCctValue }}">

    <!-- Buscador del catálogo oficial SEC/SEP -->
    <div id="catalog_mode_{{ $uid }}">
        <div class="position-relative">
            <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text bg-light"><i class="fas fa-school text-primary"></i></span>
                </div>
                <input type="text"
                       id="search_school_{{ $uid }}"
                       class="form-control @error($selName) is-invalid @enderror"
                       value="{{ $selValue }}"
                       placeholder="Busca tu escuela oficial SEC/SEP (ej. COBACH, CBTIS 11, CECYTE, CONALEP...)"
                       autocomplete="off">
                <div class="input-group-append">
                    <button type="button" class="btn btn-outline-secondary" id="clear_school_{{ $uid }}" title="Limpiar selección" style="display: {{ $selValue ? 'inline-block' : 'none' }};">
                        &times;
                    </button>
                </div>
            </div>

            <div id="dropdown_school_{{ $uid }}" class="list-group shadow-sm position-absolute w-100" style="z-index: 1050; max-height: 260px; overflow-y: auto; display: none;"></div>
        </div>

        <div id="badge_school_{{ $uid }}" class="mt-2 p-2 rounded bg-light border border-success text-success small" style="display: {{ ($selValue && $selCctValue) ? 'block' : 'none' }};">
            <strong>✓ Institución oficial seleccionada:</strong>
            <span id="badge_text_{{ $uid }}">{{ $selValue }}</span>
            <span id="badge_cct_{{ $uid }}" class="badge badge-primary ml-1">{{ $selCctValue ? 'CCT: ' . $selCctValue : '' }}</span>
        </div>
        <small class="form-text text-muted">
            Catálogo oficial de Nivel Medio Superior (SEC Sonora / SEP). Escribe siglas o nombre para elegir de la lista.
        </small>
    </div>

    <!-- Opción de escuela foránea / fuera de catálogo -->
    <div class="custom-control custom-checkbox mt-2">
        <input type="checkbox" class="custom-control-input school-other-toggle" id="other_chk_{{ $uid }}">
        <label class="custom-control-label small text-secondary" for="other_chk_{{ $uid }}">
            Mi escuela es foránea (fuera de Sonora) o no aparece en el catálogo oficial SEC/SEP
        </label>
    </div>

    <div id="manual_mode_{{ $uid }}" class="mt-2" style="display: none;">
        <input type="text"
               id="manual_school_{{ $uid }}"
               class="form-control @error($selName) is-invalid @enderror"
               placeholder="Escribe el nombre completo de tu preparatoria y ciudad/estado">
        <small class="form-text text-warning font-weight-bold">
            Usa esta opción únicamente si tu preparatoria no se encuentra en el catálogo oficial de Sonora.
        </small>
    </div>
</div>

@once
@push('scripts')
<script>
(function() {
    var cachedSchools = null;
    var fetchPromise = null;

    function normalizeText(str) {
        return (str || '').toString()
            .normalize('NFD').replace(/[\u0300-\u036f]/g, '')
            .toUpperCase().trim();
    }

    function expandQuery(q) {
        var norm = normalizeText(q);
        var tokens = norm.split(/\s+/).filter(Boolean);
        var expanded = [];
        var aliases = {
            'COBACH': 'COLEGIO DE BACHILLERES',
            'CBTIS': 'BACHILLERATO TECNOLOGICO INDUSTRIAL',
            'CBTA': 'BACHILLERATO TECNOLOGICO AGROPECUARIO',
            'CETIS': 'ESTUDIOS TECNOLOGICOS INDUSTRIAL',
            'CETMAR': 'ESTUDIOS TECNOLOGICOS DEL MAR',
            'CECYTE': 'ESTUDIOS CIENTIFICOS Y TECNOLOGICOS',
            'CECYTES': 'ESTUDIOS CIENTIFICOS Y TECNOLOGICOS',
            'CONALEP': 'CONALEP',
            'PREPA': 'PREPARATORIA'
        };
        tokens.forEach(function(tok) {
            if (aliases[tok]) {
                aliases[tok].split(/\s+/).forEach(function(a) { expanded.push(a); });
            } else {
                expanded.push(tok);
            }
        });
        return expanded;
    }

    function getSchools() {
        if (cachedSchools) return Promise.resolve(cachedSchools);
        if (!fetchPromise) {
            fetchPromise = fetch('/data/escuelas_sonora.json')
                .then(function(r) { return r.json(); })
                .then(function(data) {
                    cachedSchools = data.map(function(item) {
                        item._norm = normalizeText(item.nombre + ' ' + item.municipio + ' ' + item.cct + ' ' + item.localidad);
                        return item;
                    });
                    return cachedSchools;
                })
                .catch(function() { return []; });
        }
        return fetchPromise;
    }

    function initSchoolSelector(wrapper) {
        var uid = wrapper.id.replace('wrapper_', '');
        var hiddenSchool = document.getElementById('hidden_school_' + uid);
        var hiddenCct = document.getElementById('hidden_cct_' + uid);
        var searchInput = document.getElementById('search_school_' + uid);
        var dropdown = document.getElementById('dropdown_school_' + uid);
        var clearBtn = document.getElementById('clear_school_' + uid);
        var badge = document.getElementById('badge_school_' + uid);
        var badgeText = document.getElementById('badge_text_' + uid);
        var badgeCct = document.getElementById('badge_cct_' + uid);
        var otherChk = document.getElementById('other_chk_' + uid);
        var catalogBox = document.getElementById('catalog_mode_' + uid);
        var manualBox = document.getElementById('manual_mode_' + uid);
        var manualInput = document.getElementById('manual_school_' + uid);

        var initialSchool = wrapper.getAttribute('data-initial-school') || '';
        var initialCct = wrapper.getAttribute('data-initial-cct') || '';

        if (initialSchool && !initialCct) {
            // Si venía de texto previo sin CCT, permitir seguir editando en modo catálogo o manual
            getSchools().then(function(list) {
                var found = list.find(function(s) {
                    return normalizeText(s.nombre + ' (' + s.municipio + ')') === normalizeText(initialSchool)
                        || normalizeText(s.nombre) === normalizeText(initialSchool);
                });
                if (found) {
                    selectItem(found);
                } else {
                    otherChk.checked = true;
                    toggleManualMode(true);
                    manualInput.value = initialSchool;
                }
            });
        }

        function selectItem(item) {
            var displayVal = item.nombre + ' (' + item.municipio + ')';
            hiddenSchool.value = displayVal;
            hiddenCct.value = item.cct || '';
            searchInput.value = displayVal;
            badgeText.textContent = displayVal;
            badgeCct.textContent = item.cct ? ('CCT: ' + item.cct) : '';
            badge.style.display = 'block';
            clearBtn.style.display = 'inline-block';
            dropdown.style.display = 'none';
        }

        function renderResults(query) {
            getSchools().then(function(list) {
                var terms = expandQuery(query);
                var matches = list.filter(function(item) {
                    if (terms.length === 0) return true;
                    return terms.every(function(t) {
                        return item._norm.indexOf(t) !== -1;
                    });
                }).slice(0, 40);

                dropdown.innerHTML = '';
                if (matches.length === 0) {
                    var empty = document.createElement('div');
                    empty.className = 'list-group-item text-muted small';
                    empty.textContent = 'No se encontraron coincidencias en SEC Sonora. Puedes marcar "Mi escuela es foránea o no aparece".';
                    dropdown.appendChild(empty);
                } else {
                    matches.forEach(function(item) {
                        var a = document.createElement('a');
                        a.href = '#';
                        a.className = 'list-group-item list-group-item-action py-2 px-3';
                        a.innerHTML = '<div class="font-weight-bold text-dark small">' + item.nombre + '</div>'
                            + '<div class="text-muted" style="font-size: 0.75rem;">' + item.municipio + ' • ' + item.nivel + ' • <span class="text-primary font-weight-bold">' + item.cct + '</span></div>';
                        a.addEventListener('mousedown', function(ev) {
                            ev.preventDefault();
                            selectItem(item);
                        });
                        dropdown.appendChild(a);
                    });
                }
                dropdown.style.display = 'block';
            });
        }

        searchInput.addEventListener('focus', function() {
            renderResults(this.value);
        });

        searchInput.addEventListener('input', function() {
            // Al editar texto manualmente sin elegir de la lista, limpiar selección confirmada hasta que elija
            hiddenSchool.value = '';
            hiddenCct.value = '';
            badge.style.display = 'none';
            clearBtn.style.display = this.value ? 'inline-block' : 'none';
            renderResults(this.value);
        });

        searchInput.addEventListener('blur', function() {
            setTimeout(function() { dropdown.style.display = 'none'; }, 180);
        });

        clearBtn.addEventListener('click', function() {
            searchInput.value = '';
            hiddenSchool.value = '';
            hiddenCct.value = '';
            badge.style.display = 'none';
            clearBtn.style.display = 'none';
            searchInput.focus();
            renderResults('');
        });

        function toggleManualMode(isManual) {
            if (isManual) {
                catalogBox.style.display = 'none';
                manualBox.style.display = 'block';
                hiddenCct.value = '';
                hiddenSchool.value = manualInput.value.trim();
            } else {
                manualBox.style.display = 'none';
                catalogBox.style.display = 'block';
                hiddenSchool.value = badge.style.display === 'block' ? searchInput.value.trim() : '';
            }
        }

        otherChk.addEventListener('change', function() {
            toggleManualMode(this.checked);
            if (this.checked) manualInput.focus();
        });

        manualInput.addEventListener('input', function() {
            hiddenSchool.value = this.value.trim();
            hiddenCct.value = '';
        });

        // Validar al enviar formulario padre si es requerido
        var form = wrapper.closest('form');
        if (form && wrapper.getAttribute('data-required') === '1') {
            form.addEventListener('submit', function(e) {
                if (!hiddenSchool.value.trim()) {
                    e.preventDefault();
                    alert('Por favor selecciona una escuela del catálogo oficial SEC/SEP (o marca la casilla de escuela foránea para escribirla).');
                    if (otherChk.checked) {
                        manualInput.focus();
                    } else {
                        searchInput.focus();
                    }
                }
            });
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.school-selector-wrapper').forEach(initSchoolSelector);
    });
})();
</script>
@endpush
@endonce
