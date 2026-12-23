(function (wp) {
  var el = wp.element.createElement;
  var InspectorControls = wp.blockEditor.InspectorControls;
  var useBlockProps = wp.blockEditor.useBlockProps;
  var PanelBody = wp.components.PanelBody;
  var ToggleControl = wp.components.ToggleControl;
  var TextControl = wp.components.TextControl;
  var TextareaControl = wp.components.TextareaControl;
  var Button = wp.components.Button;

  wp.blocks.registerBlockType('shadcn-blocks/pricing-table', {
    edit: function (props) {
      var a = props.attributes;
      var plans = Array.isArray(a.plans) ? a.plans : [];
      var blockProps = useBlockProps({ className: 'bcx-pricing' });

      function updatePlan(idx, key, val) {
        var next = plans.map(function (p, i) {
          if (i !== idx) return p;
          var copy = Object.assign({}, p);
          copy[key] = val;
          return copy;
        });
        props.setAttributes({ plans: next });
      }

      return el(wp.element.Fragment, null,
        el(InspectorControls, null,
          el(PanelBody, { title: 'Billing Toggle', initialOpen: true },
            el(ToggleControl, { label: 'Show Monthly / Annual toggle', checked: !!a.showBillingToggle, onChange: function (v) { props.setAttributes({ showBillingToggle: v }); } }),
            el(TextControl, { label: 'Monthly Label', value: a.monthlyLabel || '', onChange: function (v) { props.setAttributes({ monthlyLabel: v }); } }),
            el(TextControl, { label: 'Annual Label', value: a.annualLabel || '', onChange: function (v) { props.setAttributes({ annualLabel: v }); } }),
            el(TextControl, { label: 'Annual Savings Badge', value: a.annualBadge || '', onChange: function (v) { props.setAttributes({ annualBadge: v }); } })
          ),
          el(PanelBody, { title: 'Plans (' + plans.length + ')', initialOpen: false },
            plans.map(function (p, idx) {
              return el('div', { key: idx, style: { marginBottom: '14px', paddingBottom: '14px', borderBottom: '1px solid #e4e4e7' } },
                el(TextControl, { label: 'Plan Name', value: p.name || '', onChange: function (v) { updatePlan(idx, 'name', v); } }),
                el(TextControl, { label: 'Description', value: p.description || '', onChange: function (v) { updatePlan(idx, 'description', v); } }),
                el(TextControl, { label: 'Monthly Price', value: p.monthlyPrice || '', onChange: function (v) { updatePlan(idx, 'monthlyPrice', v); } }),
                el(TextControl, { label: 'Annual Price', value: p.annualPrice || '', onChange: function (v) { updatePlan(idx, 'annualPrice', v); } }),
                el(TextControl, { label: 'Badge (optional)', value: p.badge || '', onChange: function (v) { updatePlan(idx, 'badge', v); } }),
                el(ToggleControl, { label: 'Highlight Featured Tier', checked: !!p.featured, onChange: function (v) { updatePlan(idx, 'featured', v); } }),
                el(TextareaControl, { label: 'Features (one per line)', value: p.features || '', onChange: function (v) { updatePlan(idx, 'features', v); } }),
                el(TextControl, { label: 'CTA Label', value: p.ctaLabel || '', onChange: function (v) { updatePlan(idx, 'ctaLabel', v); } }),
                el(TextControl, { label: 'CTA URL', value: p.ctaUrl || '', onChange: function (v) { updatePlan(idx, 'ctaUrl', v); } }),
                el(Button, { isDestructive: true, isSmall: true, onClick: function () { props.setAttributes({ plans: plans.filter(function (_, i) { return i !== idx; }) }); } }, 'Remove Plan')
              );
            }),
            el(Button, { variant: 'secondary', onClick: function () { props.setAttributes({ plans: plans.concat([{ name: 'New Plan', description: '', monthlyPrice: '$49', annualPrice: '$469', monthlyPeriod: '/mo', annualPeriod: '/yr', badge: '', featured: false, features: 'Feature one\nFeature two', ctaLabel: 'Choose Plan', ctaUrl: '#' }]) }); } }, '+ Add Plan')
          )
        ),
        el('div', blockProps,
          el('div', { className: 'bcx-pricing__grid' },
            plans.map(function (p, idx) {
              return el('div', { key: idx, className: 'bcx-card bcx-pricing__card' + (p.featured ? ' is-featured' : '') },
                el('div', { className: 'bcx-card__inner' },
                  el('h3', { className: 'bcx-pricing__name' }, p.name || 'Plan'),
                  el('div', { className: 'bcx-pricing__price' }, p.monthlyPrice || '$0'),
                  el('p', { className: 'bcx-pricing__desc' }, p.description || '')
                )
              );
            })
          )
        )
      );
    },
    save: function () { return null; }
  });
})(window.wp);
