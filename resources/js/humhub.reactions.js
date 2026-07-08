humhub.module('humhub.reactions', function (module, require, $) {
    var client = require('client');
    var event = require('event');

    var MOBILE_BREAKPOINT = 767;
    var VIEWPORT_PADDING = 8;
    var PICKER_PORTAL_ID = 'hh-reactions-picker-portal';

    var getCounts = function ($root) {
        var counts = {};

        $root.find('.hh-reactions-count-item').each(function () {
            var $item = $(this);
            var key = $item.data('emoji-key');
            counts[key] = parseInt($item.find('.hh-reactions-count-value').text(), 10) || 0;
        });

        return counts;
    };

    var getCurrentReaction = function ($root) {
        var value = $root.attr('data-current-reaction') || '';
        return value === '' ? null : value;
    };

    var setState = function ($root, counts, currentReaction) {
        $root.attr('data-current-reaction', currentReaction || '');
        $root.toggleClass('is-reacted', !!currentReaction);

        $root.find('.hh-reactions-count-item').each(function () {
            var $item = $(this);
            var key = $item.data('emoji-key');
            var count = counts[key] || 0;
            $item.find('.hh-reactions-count-value').text(count);
            $item.toggleClass('hh-reactions-count-item-hidden', count <= 0);
        });

        getPicker($root).find('.hh-reactions-picker-item').removeClass('is-selected');
        if (currentReaction) {
            getPicker($root).find('.hh-reactions-picker-item[data-emoji-key="' + currentReaction + '"]').addClass('is-selected');
        }
    };

    var applyToggle = function (counts, currentReaction, emojiKey) {
        var next = $.extend({}, counts);
        var nextReaction;

        if (currentReaction === emojiKey) {
            next[emojiKey] = Math.max(0, (next[emojiKey] || 1) - 1);
            nextReaction = null;
        } else {
            if (currentReaction) {
                next[currentReaction] = Math.max(0, (next[currentReaction] || 1) - 1);
            }
            next[emojiKey] = (next[emojiKey] || 0) + 1;
            nextReaction = emojiKey;
        }

        return {
            counts: next,
            currentReaction: nextReaction
        };
    };

    var postReaction = function ($root, emojiKey) {
        var previousCounts = getCounts($root);
        var previousReaction = getCurrentReaction($root);
        var optimistic = applyToggle(previousCounts, previousReaction, emojiKey);

        setState($root, optimistic.counts, optimistic.currentReaction);
        closeAllPickers();

        client.post($root.attr('data-react-url'), {
            dataType: 'json',
            data: {
                emojiKey: emojiKey
            }
        }).then(function (response) {
            if (response && response.counts) {
                setState($root, response.counts, response.currentReaction || null);
            }
        }).catch(function (err) {
            setState($root, previousCounts, previousReaction);
            module.log.error(err, true);
        });
    };

    var isMobileViewport = function () {
        return window.innerWidth <= MOBILE_BREAKPOINT;
    };

    var getViewportMetrics = function () {
        var viewport = window.visualViewport;

        return {
            width: viewport ? viewport.width : window.innerWidth,
            height: viewport ? viewport.height : window.innerHeight,
            offsetTop: viewport ? viewport.offsetTop : 0,
            offsetLeft: viewport ? viewport.offsetLeft : 0
        };
    };

    var ensurePickerPortal = function () {
        var $portal = $('#' + PICKER_PORTAL_ID);

        if (!$portal.length) {
            $portal = $('<div>', {id: PICKER_PORTAL_ID}).appendTo('body');
        }

        return $portal;
    };

    var getOwnerId = function ($root) {
        var ownerId = $root.attr('id');

        if (!ownerId) {
            ownerId = 'hh-reactions-owner-' + Math.random().toString(36).slice(2);
            $root.attr('id', ownerId);
        }

        return ownerId;
    };

    var getPicker = function ($root) {
        var ownerId = getOwnerId($root);
        var $portalPicker = $('.hh-reactions-picker[data-owner-id="' + ownerId + '"]');

        if ($portalPicker.length) {
            return $portalPicker;
        }

        return $root.find('.hh-reactions-picker');
    };

    var resetPickerStyles = function ($picker) {
        $picker.css({
            position: '',
            top: '',
            left: '',
            right: '',
            bottom: '',
            width: '',
            transform: ''
        });
    };

    var restorePicker = function ($root) {
        var $picker = getPicker($root);

        if (!$picker.length || !$picker.hasClass('is-portal-picker')) {
            return;
        }

        resetPickerStyles($picker);
        $picker.removeClass('is-portal-picker').removeAttr('data-owner-id');
        $root.find('.hh-reactions-picker-wrap').append($picker);
    };

    var movePickerToPortal = function ($root, $picker) {
        var ownerId = getOwnerId($root);

        $picker.attr('data-owner-id', ownerId);
        $picker.addClass('is-portal-picker');
        ensurePickerPortal().append($picker);
    };

    var positionPicker = function ($root) {
        var $picker = getPicker($root);

        if (!isMobileViewport()) {
            restorePicker($root);
            resetPickerStyles($picker);
            return;
        }

        if (!$picker.hasClass('is-portal-picker')) {
            movePickerToPortal($root, $picker);
        }

        var $trigger = $root.find('.hh-reactions-trigger');
        var triggerRect = $trigger[0].getBoundingClientRect();
        var metrics = getViewportMetrics();
        var pickerWidth = metrics.width - (VIEWPORT_PADDING * 2);
        var isComment = $root.closest('.comment').length > 0;

        $picker.css({
            position: 'fixed',
            left: (metrics.offsetLeft + VIEWPORT_PADDING) + 'px',
            right: 'auto',
            width: pickerWidth + 'px',
            bottom: 'auto',
            transform: 'none'
        });

        window.requestAnimationFrame(function () {
            if (!$root.hasClass('is-picker-open')) {
                return;
            }

            var pickerHeight = $picker.outerHeight();
            var top = isComment
                ? triggerRect.top - pickerHeight - 6
                : triggerRect.bottom + 6;

            if (isComment && top < metrics.offsetTop + VIEWPORT_PADDING) {
                top = triggerRect.bottom + 6;
            } else if (!isComment && top + pickerHeight > metrics.offsetTop + metrics.height - VIEWPORT_PADDING) {
                top = triggerRect.top - pickerHeight - 6;
            }

            top = Math.max(
                metrics.offsetTop + VIEWPORT_PADDING,
                Math.min(top, metrics.offsetTop + metrics.height - pickerHeight - VIEWPORT_PADDING)
            );

            $picker.css('top', top + 'px');
        });
    };

    var closeAllPickers = function () {
        $('.hh-reactions-button.is-picker-open').each(function () {
            restorePicker($(this));
        });
        $('.hh-reactions-button.is-picker-open').removeClass('is-picker-open');
    };

    var initEvents = function () {
        $(document).off('.humhub-reactions');

        $(document).on('click.humhub-reactions', '.hh-reactions-trigger', function (evt) {
            evt.preventDefault();
            evt.stopImmediatePropagation();

            var $root = $(this).closest('.hh-reactions-button');
            var isOpen = $root.hasClass('is-picker-open');

            closeAllPickers();

            if (!isOpen) {
                $root.addClass('is-picker-open');
                positionPicker($root);
            }
        });

        $(document).on('click.humhub-reactions', '.hh-reactions-picker-item', function (evt) {
            evt.preventDefault();
            evt.stopImmediatePropagation();

            var $picker = $(this).closest('.hh-reactions-picker');
            var ownerId = $picker.attr('data-owner-id');
            var $root = ownerId ? $('#' + ownerId) : $(this).closest('.hh-reactions-button');

            postReaction($root, $(this).data('emoji-key'));
        });

        $(document).on('click.humhub-reactions', '.hh-reactions-count-item', function (evt) {
            evt.stopPropagation();
            closeAllPickers();
        });

        $(document).on('click.humhub-reactions', function (evt) {
            if ($(evt.target).closest('.hh-reactions-button, #' + PICKER_PORTAL_ID).length) {
                return;
            }
            closeAllPickers();
        });
    };

    var initViewportHandlers = function () {
        $(window).off('.humhub-reactions-viewport');
        $(window).on('resize.humhub-reactions-viewport scroll.humhub-reactions-viewport', function () {
            $('.hh-reactions-button.is-picker-open').each(function () {
                positionPicker($(this));
            });
        });

        if (window.visualViewport) {
            window.visualViewport.removeEventListener('resize', positionOpenPickers);
            window.visualViewport.removeEventListener('scroll', positionOpenPickers);
            window.visualViewport.addEventListener('resize', positionOpenPickers);
            window.visualViewport.addEventListener('scroll', positionOpenPickers);
        }
    };

    var positionOpenPickers = function () {
        $('.hh-reactions-button.is-picker-open').each(function () {
            positionPicker($(this));
        });
    };

    initEvents();
    initViewportHandlers();
    event.on('humhub:ready', function () {
        initEvents();
        initViewportHandlers();
    });

    module.export({
        init: initEvents
    });
});
