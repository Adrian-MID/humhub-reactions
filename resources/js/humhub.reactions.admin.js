humhub.module('humhub.reactions.admin', function (module, require, $) {
    var event = require('event');
    var text = module.config.text || {};
    var $picker;
    var $selectedList;
    var $grid;
    var $search;
    var $groupFilter;
    var $hiddenInput;
    var catalog = [];
    var flatEmojis = [];
    var selected = [];

    var parseSelected = function (raw) {
        if (!raw) {
            return [];
        }

        try {
            var parsed = JSON.parse(raw);
            return Array.isArray(parsed) ? parsed : [];
        } catch (e) {
            return [];
        }
    };

    var isSelected = function (emoji) {
        return selected.some(function (item) {
            return item.emoji === emoji;
        });
    };

    var syncHiddenInput = function () {
        $hiddenInput.val(JSON.stringify(selected));
    };

    var renderSelected = function () {
        $selectedList.empty();

        if (!selected.length) {
            $selectedList.append(
                $('<div>', {
                    'class': 'hh-reactions-admin-selected-empty',
                    text: text.emptySelection
                })
            );
            syncHiddenInput();
            return;
        }

        selected.forEach(function (item, index) {
            var $item = $('<div>', {'class': 'hh-reactions-admin-selected-item'});
            $item.append($('<span>', {'class': 'hh-reactions-admin-selected-emoji', text: item.emoji}));
            $item.append($('<span>', {
                'class': 'hh-reactions-admin-selected-label-text',
                text: item.label || item.emoji,
                title: item.label || item.emoji
            }));
            $item.append(
                $('<button>', {
                    type: 'button',
                    'class': 'hh-reactions-admin-remove',
                    text: '×',
                    title: text.remove,
                    'aria-label': text.remove
                }).on('click', function () {
                    selected.splice(index, 1);
                    renderSelected();
                    renderGrid();
                })
            );
            $selectedList.append($item);
        });

        syncHiddenInput();
    };

    var getFilteredEmojis = function () {
        var query = ($search.val() || '').toLowerCase().trim();
        var group = $groupFilter.val() || '';

        return flatEmojis.filter(function (item) {
            if (group && item.group !== group) {
                return false;
            }

            if (!query) {
                return true;
            }

            return item.emoji.indexOf(query) !== -1
                || item.name.toLowerCase().indexOf(query) !== -1
                || item.slug.toLowerCase().indexOf(query) !== -1;
        });
    };

    var renderGrid = function () {
        var items = getFilteredEmojis();
        $grid.empty();

        if (!items.length) {
            $grid.append(
                $('<div>', {
                    'class': 'hh-reactions-admin-empty',
                    text: text.noResults
                })
            );
            return;
        }

        items.forEach(function (item) {
            var $btn = $('<button>', {
                type: 'button',
                'class': 'hh-reactions-admin-emoji-btn' + (isSelected(item.emoji) ? ' is-selected' : ''),
                text: item.emoji,
                title: item.name
            });

            $btn.on('click', function () {
                if (isSelected(item.emoji)) {
                    selected = selected.filter(function (entry) {
                        return entry.emoji !== item.emoji;
                    });
                } else {
                    selected.push({
                        key: item.slug,
                        emoji: item.emoji,
                        label: item.name,
                        sortOrder: (selected.length + 1) * 10
                    });
                }

                renderSelected();
                renderGrid();
            });

            $grid.append($btn);
        });
    };

    var init = function () {
        $picker = $('#hh-reactions-admin-picker');
        if (!$picker.length) {
            return;
        }

        $selectedList = $('#hh-reactions-admin-selected');
        $grid = $('#hh-reactions-admin-grid');
        $search = $('#hh-reactions-admin-search');
        $groupFilter = $('#hh-reactions-admin-group-filter');
        $hiddenInput = $('#configureform-reactionsjson');
        catalog = window.humhubReactionsAdminCatalog || [];

        flatEmojis = [];
        catalog.forEach(function (group) {
            (group.emojis || []).forEach(function (item) {
                flatEmojis.push({
                    emoji: item.emoji,
                    name: item.name,
                    slug: item.slug,
                    group: group.group
                });
            });
        });

        selected = parseSelected($picker.attr('data-selected'));
        renderSelected();
        renderGrid();

        $search.on('input', renderGrid);
        $groupFilter.on('change', renderGrid);
    };

    module.export({
        init: init
    });

    event.on('humhub:ready', init);
});
