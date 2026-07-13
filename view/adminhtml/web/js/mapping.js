/**
 * Copyright © CreateswowTech. All rights reserved.
 */
define([
    'jquery',
    'mage/translate'
], function ($, $t) {
    'use strict';

    return function (config, element) {
        var $root = $(element),
            $channel = $root.find('#cwt-mapping-channel'),
            $loadBtn = $root.find('#cwt-mapping-load'),
            $tbody = $root.find('#cwt-mapping-tbody'),
            $json = $root.find('#cwt-mapping-json'),
            $status = $root.find('#cwt-mapping-status'),
            $copyBtn = $root.find('#cwt-mapping-copy');

        function renderFields(fields) {
            $tbody.empty();

            if (!fields || !fields.length) {
                $tbody.append(
                    $('<tr/>').append(
                        $('<td/>').attr('colspan', 6).text($t('No fields found for this channel.'))
                    )
                );
                return;
            }

            fields.forEach(function (field) {
                var $tr = $('<tr/>');
                $tr.append($('<td/>').text(field.code || ''));
                $tr.append($('<td/>').text(field.label || ''));
                $tr.append($('<td/>').text(field.suggested_attribute || ''));
                $tr.append($('<td/>').text(field.required ? $t('Yes') : $t('No')));
                $tr.append($('<td/>').text(field.transform || ''));
                $tr.append($('<td/>').text(field.static_value || ''));
                $tbody.append($tr);
            });
        }

        function loadFields() {
            var channel = $channel.val();
            $status.text($t('Loading…'));

            $.ajax({
                url: config.fieldsUrl,
                type: 'GET',
                dataType: 'json',
                data: {
                    channel: channel,
                    form_key: config.formKey
                }
            }).done(function (response) {
                if (!response || !response.success) {
                    $status.text($t('Failed to load channel fields.'));
                    return;
                }

                renderFields(response.fields || []);
                $json.val(JSON.stringify(response.default_mappings || [], null, 2));
                $status.text($t('Loaded fields for channel: %1').replace('%1', response.channel));
            }).fail(function () {
                $status.text($t('AJAX request failed.'));
            });
        }

        $loadBtn.on('click', function (e) {
            e.preventDefault();
            loadFields();
        });

        $copyBtn.on('click', function (e) {
            e.preventDefault();
            $json.trigger('select');
            try {
                document.execCommand('copy');
                $status.text($t('Mappings JSON copied to clipboard.'));
            } catch (err) {
                $status.text($t('Select the JSON and copy manually (Ctrl/Cmd+C).'));
            }
        });

        // Auto-load first channel
        loadFields();
    };
});
