<?php

class shopMysaleschannelPluginSalesChannelType extends shopSalesChannelType
{
    /**
     * Override this method to define the list
     * of custom channel setup fields.
     */
    protected function getFormFieldsConfig($values = []): array
    {
        return [
            'stock_id' => [
                'title' => _w('Stock'),
                'description' => '',
                'control_type' => waHtmlControl::SELECT,
                'options' => array_map(
                    function ($stock) {
                        return [
                            'value' => $stock['id'],
                            'title' => $stock['name']
                        ];
                    },
                    [
                        '' => [
                            'id' => '',
                            'name' => _wp('Select stock')
                        ]
                    ] + shopHelper::getStocks()
                ),
            ],
        ];
    }

    /**
     * Override this method to apply server-side validation
     * to channel settings before saving.
     */
    public function sanitizeAndValidateParams(?int $id, array &$params, $params_mode): array
    {
        $errors = [];
        if ($params_mode == 'set' && empty($params['stock_id'])) {
            $errors['stock_id'] = [
                'error_description' => _w('This field is required'),
                'field' => 'data[params][stock_id]',
            ];
        }

        if (isset($params['stock_id'])) {
            $stocks = shopHelper::getStocks();
            if (!isset($stocks[$params['stock_id']])) {
                $errors['stock_id'] = [
                    'error_description' => _w('This field is required'),
                    'field' => 'data[params][stock_id]',
                ];
            }
        }

        return array_values($errors);
    }

    /**
     * Override this method only if you need
     * a custom setup interface in the backend.
     */
    public function getFormHtml(array $channel): string
    {
        if (empty($channel['id'])) {
            $channel['name'] = _wp('My sales channel');
        }

        $field_params = [
            'namespace' => 'data',
            'title_wrapper' => '%s',
            'description_wrapper' => '<br><span class="hint">%s</span>',
            'control_wrapper' => '<div class="name">%s</div><div class="value">%s %s</div>',
        ];

        $form_fields = [];

        foreach ($this->getBaseFieldsConfig() as $name => $field) {
            $form_fields['__' . $name] = $this->getControl($name, $channel[$name] ?? '', $field_params + $field);
        }

        $field_params['namespace'] = ['data', 'params'];
        $form_fields += $this->getFormFields($channel, $field_params);

        $view = wa('shop')->getView();

        $view->assign([
            'channel' => $channel,
            'form_fields' => $form_fields,
        ]);

        return $view->fetch('file:plugins/mysaleschannel/templates/includes/channel_params.include.html');
    }
}
