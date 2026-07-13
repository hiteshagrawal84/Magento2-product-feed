/**
 * Copyright © CreateswowTech. All rights reserved.
 */
define([
    'Magento_Ui/js/form/components/button',
    'uiRegistry',
    'jquery',
    'mage/translate'
], function (Button, registry, $, $t) {
    'use strict';

    return Button.extend({
        defaults: {
            defaultsUrl: '',
            mappingsTarget: '',
            channelField: '',
            elementTmpl: 'ui/form/element/button',
            title: $t('Load Recommended Mappings')
        },

        /**
         * @returns {Object}
         */
        action: function () {
            var channelComponent = registry.get(this.channelField),
                mappingsComponent = registry.get(this.mappingsTarget),
                channel = channelComponent ? channelComponent.value() : '',
                self = this;

            if (!channel) {
                alert($t('Please select a Channel first.'));
                return this;
            }

            if (!this.defaultsUrl || !mappingsComponent) {
                return this;
            }

            $.ajax({
                url: this.defaultsUrl,
                type: 'GET',
                dataType: 'json',
                showLoader: true,
                data: {
                    channel: channel,
                    form_key: window.FORM_KEY
                }
            }).done(function (response) {
                if (!response || !response.success) {
                    alert((response && response.message) || $t('Unable to load recommended mappings.'));
                    return;
                }

                if (mappingsComponent.clear) {
                    mappingsComponent.clear();
                }

                mappingsComponent.value(response.mappings || []);

                if (typeof mappingsComponent.reload === 'function') {
                    mappingsComponent.reload();
                }
            }).fail(function () {
                alert($t('Unable to load recommended mappings.'));
            });

            return self;
        }
    });
});
