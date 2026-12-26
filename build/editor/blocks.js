(function(){
var cfg=window.shadcnBlocksConfig||{};
var E=cfg.enabledBlocks||null;
var WC=cfg.wcReady!==false;
if((!E||E["accordion"]!==false)){(function (wp) {
  var el = wp.element.createElement;
  var InspectorControls = wp.blockEditor.InspectorControls;
  var useBlockProps = wp.blockEditor.useBlockProps;
  var PanelBody = wp.components.PanelBody;
  var ToggleControl = wp.components.ToggleControl;
  var TextControl = wp.components.TextControl;
  var TextareaControl = wp.components.TextareaControl;
  var Button = wp.components.Button;

  wp.blocks.registerBlockType('shadcn-blocks/accordion', {
    edit: function (props) {
      var a = props.attributes;
      var items = Array.isArray(a.items) ? a.items : [];
      var blockProps = useBlockProps({ className: 'bcx-accordion' });

      function updateItem(idx, key, val) {
        var next = items.map(function (it, i) {
          if (i !== idx) return it;
          var copy = Object.assign({}, it);
          copy[key] = val;
          return copy;
        });
        props.setAttributes({ items: next });
      }

      function addItem() {
        props.setAttributes({ items: items.concat([{ question: 'New question', answer: 'Answer text...' }]) });
      }

      function removeItem(idx) {
        props.setAttributes({ items: items.filter(function (_, i) { return i !== idx; }) });
      }

      return el(wp.element.Fragment, null,
        el(InspectorControls, null,
          el(PanelBody, { title: 'Accordion Settings', initialOpen: true },
            el(ToggleControl, { label: 'Exclusive (one open at a time)', checked: !!a.exclusive, onChange: function (v) { props.setAttributes({ exclusive: v }); } }),
            el(ToggleControl, { label: 'Open first item by default', checked: !!a.firstOpen, onChange: function (v) { props.setAttributes({ firstOpen: v }); } }),
            el(ToggleControl, { label: 'Output FAQPage JSON-LD Schema', checked: !!a.faqSchema, onChange: function (v) { props.setAttributes({ faqSchema: v }); } })
          ),
          el(PanelBody, { title: 'Items (' + items.length + ')', initialOpen: false },
            items.map(function (it, idx) {
              return el('div', { key: idx, style: { marginBottom: '12px', paddingBottom: '12px', borderBottom: '1px solid #e4e4e7' } },
                el(TextControl, { label: 'Question #' + (idx + 1), value: it.question || '', onChange: function (v) { updateItem(idx, 'question', v); } }),
                el(TextareaControl, { label: 'Answer', value: it.answer || '', onChange: function (v) { updateItem(idx, 'answer', v); } }),
                el(Button, { isDestructive: true, isSmall: true, onClick: function () { removeItem(idx); } }, 'Remove')
              );
            }),
            el(Button, { variant: 'secondary', onClick: addItem }, '+ Add Item')
          )
        ),
        el('div', blockProps,
          items.map(function (it, idx) {
            return el('details', { key: idx, className: 'bcx-accordion__item', open: idx === 0 && a.firstOpen },
              el('summary', { className: 'bcx-accordion__trigger' }, it.question || 'Untitled'),
              el('div', { className: 'bcx-accordion__content' }, it.answer || '')
            );
          })
        )
      );
    },
    save: function () { return null; }
  });
})(window.wp);}
if((!E||E["advanced-image"]!==false)){(()=>{"use strict";const l=window.wp.blocks,e=window.wp.i18n,a=window.wp.blockEditor,o=window.wp.components,n=window.ReactJSXRuntime,s=JSON.parse('{"UU":"shadcn-blocks/advanced-image"}');(0,l.registerBlockType)(s.UU,{edit:function({attributes:l,setAttributes:s}){const{url:t,alt:c,caption:i,aspectRatio:r,mask:b,hoverFilter:d,overlayColor:u,overlayOpacity:h,enableLightbox:v}=l,g=(0,a.useBlockProps)({className:`bcx-adv-img bcx-adv-img--mask-${b} bcx-adv-img--hover-${d}`});return(0,n.jsxs)(n.Fragment,{children:[(0,n.jsx)(a.InspectorControls,{children:(0,n.jsxs)(o.PanelBody,{title:(0,e.__)("Image & Mask Settings","shadcn-blocks"),children:[(0,n.jsx)(a.MediaUploadCheck,{children:(0,n.jsx)(a.MediaUpload,{onSelect:l=>s({url:l.url||"",alt:l.alt||""}),allowedTypes:["image"],render:({open:l})=>(0,n.jsxs)("div",{style:{display:"flex",gap:8,marginBottom:12},children:[(0,n.jsx)(o.Button,{variant:"secondary",onClick:l,children:t?(0,e.__)("Change Image","shadcn-blocks"):(0,e.__)("Select Image","shadcn-blocks")}),t&&(0,n.jsx)(o.Button,{isDestructive:!0,variant:"link",onClick:()=>s({url:""}),children:(0,e.__)("Clear","shadcn-blocks")})]})})}),(0,n.jsx)(o.TextControl,{label:(0,e.__)("Image URL","shadcn-blocks"),value:t,onChange:l=>s({url:l})}),(0,n.jsx)(o.TextControl,{label:(0,e.__)("Alt Text","shadcn-blocks"),value:c,onChange:l=>s({alt:l})}),(0,n.jsx)(o.TextControl,{label:(0,e.__)("Caption","shadcn-blocks"),value:i,onChange:l=>s({caption:l})}),(0,n.jsx)(o.SelectControl,{label:(0,e.__)("Aspect Ratio","shadcn-blocks"),value:r,options:[{label:"Auto",value:"auto"},{label:"1:1 Square",value:"1/1"},{label:"4:3 Classic",value:"4/3"},{label:"16:9 Wide",value:"16/9"},{label:"3:4 Portrait",value:"3/4"}],onChange:l=>s({aspectRatio:l})}),(0,n.jsx)(o.SelectControl,{label:(0,e.__)("Mask Shape","shadcn-blocks"),value:b,options:[{label:"None (Radius Token)",value:"none"},{label:"Circle",value:"circle"},{label:"Squircle",value:"squircle"},{label:"Arch",value:"arch"},{label:"Pill",value:"pill"},{label:"Hexagon",value:"hexagon"},{label:"Diamond",value:"diamond"},{label:"Organic Blob 1",value:"blob-1"},{label:"Organic Blob 2",value:"blob-2"},{label:"Organic Blob 3",value:"blob-3"}],onChange:l=>s({mask:l})}),(0,n.jsx)(o.SelectControl,{label:(0,e.__)("Hover Filter","shadcn-blocks"),value:d,options:[{label:"None",value:"none"},{label:"Zoom",value:"zoom"},{label:"Grayscale to Color",value:"grayscale-to-color"},{label:"Brighten",value:"brighten"}],onChange:l=>s({hoverFilter:l})}),(0,n.jsx)(o.TextControl,{label:(0,e.__)("Overlay Color (hex/rgba)","shadcn-blocks"),value:u,onChange:l=>s({overlayColor:l})}),(0,n.jsx)(o.RangeControl,{label:(0,e.__)("Overlay Opacity (%)","shadcn-blocks"),value:h,min:0,max:90,onChange:l=>s({overlayOpacity:l})}),(0,n.jsx)(o.ToggleControl,{label:(0,e.__)("Open in Native Lightbox","shadcn-blocks"),checked:v,onChange:l=>s({enableLightbox:l})})]})}),(0,n.jsxs)("figure",{...g,style:{margin:0},children:[(0,n.jsx)("div",{className:"bcx-adv-img__frame",style:{aspectRatio:r},children:t?(0,n.jsx)("img",{src:t,alt:c}):(0,n.jsx)("div",{style:{padding:"3.5rem 1.5rem",textAlign:"center",color:"var(--muted-foreground)"},children:(0,e.__)("Select image in inspector","shadcn-blocks")})}),i&&(0,n.jsx)("figcaption",{className:"bcx-gallery__cap",children:i})]})]})},save:()=>null})})();}
if((!E||E["alert-dialog"]!==false)){(()=>{"use strict";const e=window.wp.blocks,l=window.wp.i18n,n=window.wp.blockEditor,a=window.wp.components,t=window.ReactJSXRuntime,o=JSON.parse('{"UU":"shadcn-blocks/alert-dialog"}');(0,e.registerBlockType)(o.UU,{edit:function({attributes:e,setAttributes:o}){const{triggerLabel:s,triggerVariant:r,title:c,description:i,cancelLabel:b,confirmLabel:d,confirmUrl:g,destructive:u}=e,h=(0,n.useBlockProps)({className:"bcx-alert-dialog-wrap"});return(0,t.jsxs)(t.Fragment,{children:[(0,t.jsx)(n.InspectorControls,{children:(0,t.jsxs)(a.PanelBody,{title:(0,l.__)("Alert Dialog Settings","shadcn-blocks"),children:[(0,t.jsx)(a.TextControl,{label:(0,l.__)("Trigger Label","shadcn-blocks"),value:s,onChange:e=>o({triggerLabel:e})}),(0,t.jsx)(a.SelectControl,{label:(0,l.__)("Trigger Variant","shadcn-blocks"),value:r,options:[{label:"Default",value:"default"},{label:"Outline",value:"outline"},{label:"Destructive",value:"destructive"}],onChange:e=>o({triggerVariant:e})}),(0,t.jsx)(a.TextControl,{label:(0,l.__)("Dialog Title","shadcn-blocks"),value:c,onChange:e=>o({title:e})}),(0,t.jsx)(a.TextareaControl,{label:(0,l.__)("Description","shadcn-blocks"),value:i,onChange:e=>o({description:e})}),(0,t.jsx)(a.TextControl,{label:(0,l.__)("Cancel Label","shadcn-blocks"),value:b,onChange:e=>o({cancelLabel:e})}),(0,t.jsx)(a.TextControl,{label:(0,l.__)("Confirm Label","shadcn-blocks"),value:d,onChange:e=>o({confirmLabel:e})}),(0,t.jsx)(a.TextControl,{label:(0,l.__)("Confirm URL","shadcn-blocks"),value:g,onChange:e=>o({confirmUrl:e})}),(0,t.jsx)(a.ToggleControl,{label:(0,l.__)("Destructive Confirm Style","shadcn-blocks"),checked:u,onChange:e=>o({destructive:e})})]})}),(0,t.jsx)("div",{...h,children:(0,t.jsx)("span",{className:"bcx-btn"+("default"!==r?` bcx-btn--${r}`:""),children:s})})]})},save:()=>null})})();}
if((!E||E["announcement-bar"]!==false)){(function(wp){var el=wp.element.createElement,IC=wp.blockEditor.InspectorControls,ubp=wp.blockEditor.useBlockProps,PB=wp.components.PanelBody,TC=wp.components.TextControl,SC=wp.components.SelectControl,TG=wp.components.ToggleControl;wp.blocks.registerBlockType('shadcn-blocks/announcement-bar',{edit:function(p){var a=p.attributes,bp=ubp({className:'bcx-announce bcx-announce--'+(a.variant||'primary')});return el(wp.element.Fragment,null,el(IC,null,el(PB,{title:'Announcement Settings',initialOpen:true},el(TC,{label:'Badge',value:a.badge,onChange:function(v){p.setAttributes({badge:v});}}),el(TC,{label:'Message',value:a.message,onChange:function(v){p.setAttributes({message:v});}}),el(TC,{label:'CTA Label',value:a.ctaLabel,onChange:function(v){p.setAttributes({ctaLabel:v});}}),el(TC,{label:'CTA URL',value:a.ctaUrl,onChange:function(v){p.setAttributes({ctaUrl:v});}}),el(SC,{label:'Variant',value:a.variant,options:[{label:'Primary',value:'primary'},{label:'Secondary',value:'secondary'},{label:'Destructive',value:'destructive'}],onChange:function(v){p.setAttributes({variant:v});}}),el(TG,{label:'Dismissible (localStorage)',checked:!!a.dismissible,onChange:function(v){p.setAttributes({dismissible:v});}}))),el('div',bp,a.badge&&el('span',{className:'bcx-badge bcx-badge--secondary'},a.badge),el('span',null,a.message)));},save:function(){return null;}});})(window.wp);}
if((!E||E["avatar-group"]!==false)){(()=>{"use strict";const a=window.wp.blocks,e=window.wp.i18n,l=window.wp.blockEditor,s=window.wp.components,n=window.ReactJSXRuntime,o=JSON.parse('{"UU":"shadcn-blocks/avatar-group"}');(0,a.registerBlockType)(o.UU,{edit:function({attributes:a,setAttributes:o}){const{avatars:t,size:r,overflowCount:c,caption:i}=a,d=(0,l.useBlockProps)({style:{display:"flex",alignItems:"center",gap:"0.875rem",flexWrap:"wrap"}});return(0,n.jsxs)(n.Fragment,{children:[(0,n.jsxs)(l.InspectorControls,{children:[(0,n.jsxs)(s.PanelBody,{title:(0,e.__)("Avatar Group Settings","shadcn-blocks"),children:[(0,n.jsx)(s.SelectControl,{label:(0,e.__)("Size","shadcn-blocks"),value:r,options:[{label:"Small",value:"sm"},{label:"Medium",value:"md"},{label:"Large",value:"lg"}],onChange:a=>o({size:a})}),(0,n.jsx)(s.TextControl,{label:(0,e.__)("Overflow Badge (e.g. +12)","shadcn-blocks"),value:c,onChange:a=>o({overflowCount:a})}),(0,n.jsx)(s.TextControl,{label:(0,e.__)("Caption","shadcn-blocks"),value:i,onChange:a=>o({caption:a})})]}),(0,n.jsxs)(s.PanelBody,{title:(0,e.__)("Avatars","shadcn-blocks"),children:[t.map((a,l)=>(0,n.jsxs)("div",{style:{borderBottom:"1px solid #ddd",paddingBottom:8,marginBottom:8},children:[(0,n.jsx)(s.TextControl,{label:(0,e.__)("Name","shadcn-blocks"),value:a.name,onChange:a=>o({avatars:t.map((e,s)=>s===l?{...e,name:a}:e)})}),(0,n.jsx)(s.TextControl,{label:(0,e.__)("Image URL (optional)","shadcn-blocks"),value:a.url,onChange:a=>o({avatars:t.map((e,s)=>s===l?{...e,url:a}:e)})}),(0,n.jsx)(s.Button,{isDestructive:!0,variant:"link",onClick:()=>o({avatars:t.filter((a,e)=>e!==l)}),children:(0,e.__)("Remove","shadcn-blocks")})]},l)),(0,n.jsx)(s.Button,{variant:"secondary",onClick:()=>o({avatars:[...t,{name:"Sam Taylor",url:""}]}),children:(0,e.__)("Add Avatar","shadcn-blocks")})]})]}),(0,n.jsxs)("div",{...d,children:[(0,n.jsxs)("div",{className:"bcx-avatar-group",children:[t.map((a,e)=>(0,n.jsx)("span",{className:`bcx-avatar bcx-avatar--${r}`,children:a.url?(0,n.jsx)("img",{src:a.url,alt:a.name}):(a.name||"U").slice(0,2).toUpperCase()},e)),c&&(0,n.jsx)("span",{className:`bcx-avatar bcx-avatar--${r}`,children:c})]}),i&&(0,n.jsx)("span",{style:{fontSize:"0.875rem",color:"var(--muted-foreground)"},children:i})]})]})},save:()=>null})})();}
if((!E||E["back-to-top"]!==false)){(function(wp){var el=wp.element.createElement,IC=wp.blockEditor.InspectorControls,ubp=wp.blockEditor.useBlockProps,PB=wp.components.PanelBody,RC=wp.components.RangeControl,SC=wp.components.SelectControl,TC=wp.components.TextControl;wp.blocks.registerBlockType('shadcn-blocks/back-to-top',{edit:function(p){var a=p.attributes,bp=ubp({className:'bcx-card bcx-card__inner'});return el(wp.element.Fragment,null,el(IC,null,el(PB,{title:'Back to Top Settings',initialOpen:true},el(RC,{label:'Scroll Threshold (px)',value:a.threshold,min:80,max:2000,step:40,onChange:function(v){p.setAttributes({threshold:v});}}),el(SC,{label:'Corner Position',value:a.position,options:[{label:'Inline End (Bottom Right LTR / Left RTL)',value:'end'},{label:'Inline Start',value:'start'}],onChange:function(v){p.setAttributes({position:v});}}),el(TC,{label:'ARIA Label',value:a.label,onChange:function(v){p.setAttributes({label:v});}}))),el('div',bp,el('strong',null,'↑ Back to Top Button'),el('span',{style:{marginInlineStart:'0.5rem',opacity:0.75}},'Shows after '+(a.threshold||320)+'px scroll')));},save:function(){return null;}});})(window.wp);}
if((!E||E["before-after"]!==false)){(function (wp) {
  var el = wp.element.createElement;
  var InspectorControls = wp.blockEditor.InspectorControls;
  var useBlockProps = wp.blockEditor.useBlockProps;
  var PanelBody = wp.components.PanelBody;
  var TextControl = wp.components.TextControl;
  var RangeControl = wp.components.RangeControl;

  wp.blocks.registerBlockType('shadcn-blocks/before-after', {
    edit: function (props) {
      var a = props.attributes;
      var blockProps = useBlockProps({ className: 'bcx-before-after', style: { '--bcx-ba-pos': (a.initial || 50) + '%' } });
      return el(wp.element.Fragment, null,
        el(InspectorControls, null,
          el(PanelBody, { title: 'Comparison Images', initialOpen: true },
            el(TextControl, { label: 'Before Image URL', value: a.beforeUrl, onChange: function (v) { props.setAttributes({ beforeUrl: v }); } }),
            el(TextControl, { label: 'Before Alt Text', value: a.beforeAlt, onChange: function (v) { props.setAttributes({ beforeAlt: v }); } }),
            el(TextControl, { label: 'After Image URL', value: a.afterUrl, onChange: function (v) { props.setAttributes({ afterUrl: v }); } }),
            el(TextControl, { label: 'After Alt Text', value: a.afterAlt, onChange: function (v) { props.setAttributes({ afterAlt: v }); } }),
            el(RangeControl, { label: 'Initial Split (%)', value: a.initial, min: 0, max: 100, onChange: function (v) { props.setAttributes({ initial: v }); } })
          )
        ),
        el('div', blockProps,
          a.beforeUrl && a.afterUrl
            ? el('span', { style: { fontSize: '0.875rem', color: 'var(--muted-foreground)' } }, 'Before / After slider preview ready')
            : el('p', { style: { padding: '2rem', textAlign: 'center', margin: 0, color: 'var(--muted-foreground)' } }, 'Add Before and After image URLs in block settings.')
        )
      );
    },
    save: function () { return null; }
  });
})(window.wp);}
if((!E||E["bento-grid"]!==false)){(function(wp){var el=wp.element.createElement,IC=wp.blockEditor.InspectorControls,ubp=wp.blockEditor.useBlockProps,PB=wp.components.PanelBody,RC=wp.components.RangeControl,TC=wp.components.TextControl;wp.blocks.registerBlockType('shadcn-blocks/bento-grid',{edit:function(p){var a=p.attributes,bp=ubp({className:'bcx-bento'});return el(wp.element.Fragment,null,el(IC,null,el(PB,{title:'Bento Grid Settings',initialOpen:true},el(RC,{label:'Columns',value:a.columns,min:2,max:4,onChange:function(v){p.setAttributes({columns:v});}}),el(TC,{label:'Gap',value:a.gap,onChange:function(v){p.setAttributes({gap:v});}}))),el('div',bp,(a.items||[]).map(function(it,i){return el('div',{key:i,className:'bcx-bento__cell bcx-bento__cell--'+(it.span||'1x1')},it.badge&&el('span',{className:'bcx-badge bcx-badge--secondary'},it.badge),el('strong',null,it.title),el('p',{style:{margin:0,opacity:0.75,fontSize:'0.85rem'}},it.description));})));},save:function(){return null;}});})(window.wp);}
if((!E||E["blockquote"]!==false)){(()=>{"use strict";const e=window.wp.blocks,a=window.wp.i18n,l=window.wp.blockEditor,o=window.wp.components,s=window.ReactJSXRuntime,n=JSON.parse('{"UU":"shadcn-blocks/blockquote"}');(0,e.registerBlockType)(n.UU,{edit:function({attributes:e,setAttributes:n}){const{quote:t,author:r,role:c,variant:d,avatarUrl:i,enableShareX:h}=e,u="bcx-quote"+("border"!==d?` bcx-quote--${d}`:""),b=(0,l.useBlockProps)({className:u});return(0,s.jsxs)(s.Fragment,{children:[(0,s.jsx)(l.InspectorControls,{children:(0,s.jsxs)(o.PanelBody,{title:(0,a.__)("Blockquote Settings","shadcn-blocks"),children:[(0,s.jsx)(o.SelectControl,{label:(0,a.__)("Variant","shadcn-blocks"),value:d,options:[{label:(0,a.__)("Border Start","shadcn-blocks"),value:"border"},{label:(0,a.__)("Card","shadcn-blocks"),value:"card"},{label:(0,a.__)("Centered","shadcn-blocks"),value:"centered"}],onChange:e=>n({variant:e})}),(0,s.jsx)(o.TextControl,{label:(0,a.__)("Author Name","shadcn-blocks"),value:r,onChange:e=>n({author:e})}),(0,s.jsx)(o.TextControl,{label:(0,a.__)("Author Role / Source","shadcn-blocks"),value:c,onChange:e=>n({role:e})}),(0,s.jsx)(o.ToggleControl,{label:(0,a.__)("Show Click-to-Post on X Button","shadcn-blocks"),checked:h,onChange:e=>n({enableShareX:e})}),(0,s.jsx)(l.MediaUploadCheck,{children:(0,s.jsx)(l.MediaUpload,{onSelect:e=>n({avatarUrl:e.url||""}),allowedTypes:["image"],render:({open:e})=>(0,s.jsxs)("div",{style:{display:"flex",gap:8},children:[(0,s.jsx)(o.Button,{variant:"secondary",onClick:e,children:i?(0,a.__)("Change Avatar","shadcn-blocks"):(0,a.__)("Select Avatar","shadcn-blocks")}),i&&(0,s.jsx)(o.Button,{isDestructive:!0,variant:"link",onClick:()=>n({avatarUrl:""}),children:(0,a.__)("Clear","shadcn-blocks")})]})})})]})}),(0,s.jsxs)("blockquote",{...b,children:[(0,s.jsx)(l.RichText,{tagName:"p",className:"bcx-quote__text",value:t,onChange:e=>n({quote:e})}),(0,s.jsxs)("footer",{className:"bcx-quote__cite",children:[i&&(0,s.jsx)("span",{className:"bcx-avatar bcx-avatar--sm",children:(0,s.jsx)("img",{src:i,alt:r})}),(0,s.jsxs)("div",{children:[(0,s.jsx)("strong",{children:r}),c&&(0,s.jsx)("span",{style:{color:"var(--muted-foreground)",marginInlineStart:6},children:c})]})]})]})]})},save:()=>null})})();}
if((!E||E["breadcrumbs"]!==false)){(function (wp) {
  var el = wp.element.createElement;
  var InspectorControls = wp.blockEditor.InspectorControls;
  var useBlockProps = wp.blockEditor.useBlockProps;
  var PanelBody = wp.components.PanelBody;
  var TextControl = wp.components.TextControl;
  var ToggleControl = wp.components.ToggleControl;

  wp.blocks.registerBlockType('shadcn-blocks/breadcrumbs', {
    edit: function (props) {
      var a = props.attributes;
      var blockProps = useBlockProps({ className: 'bcx-breadcrumbs' });
      return el(wp.element.Fragment, null,
        el(InspectorControls, null,
          el(PanelBody, { title: 'Breadcrumbs Settings', initialOpen: true },
            el(TextControl, { label: 'Home Label', value: a.homeLabel || 'Home', onChange: function (v) { props.setAttributes({ homeLabel: v }); } }),
            el(TextControl, { label: 'Separator', value: a.separator || '/', onChange: function (v) { props.setAttributes({ separator: v }); } }),
            el(ToggleControl, { label: 'Show Current Page', checked: !!a.showCurrent, onChange: function (v) { props.setAttributes({ showCurrent: v }); } }),
            el(ToggleControl, { label: 'Output BreadcrumbList JSON-LD', checked: !!a.outputSchema, onChange: function (v) { props.setAttributes({ outputSchema: v }); } })
          )
        ),
        el('nav', blockProps,
          el('ol', { className: 'bcx-breadcrumbs__list' },
            el('li', null, a.homeLabel || 'Home'),
            el('li', { className: 'bcx-breadcrumbs__sep', 'aria-hidden': 'true' }, a.separator || '/'),
            el('li', null, 'Category'),
            a.showCurrent ? el('li', { className: 'bcx-breadcrumbs__sep', 'aria-hidden': 'true' }, a.separator || '/') : null,
            a.showCurrent ? el('li', { className: 'is-current' }, 'Current Page') : null
          )
        )
      );
    },
    save: function () { return null; }
  });
})(window.wp);}
if((!E||E["business-hours"]!==false)){(function(wp){var el=wp.element.createElement,IC=wp.blockEditor.InspectorControls,ubp=wp.blockEditor.useBlockProps,PB=wp.components.PanelBody,TC=wp.components.TextControl,TG=wp.components.ToggleControl;wp.blocks.registerBlockType('shadcn-blocks/business-hours',{edit:function(p){var a=p.attributes,bp=ubp({className:'bcx-hours'});return el(wp.element.Fragment,null,el(IC,null,el(PB,{title:'Business Hours',initialOpen:true},el(TC,{label:'Heading',value:a.heading,onChange:function(v){p.setAttributes({heading:v});}}),el(TG,{label:'Show Open/Closed Status Badge',checked:!!a.showStatus,onChange:function(v){p.setAttributes({showStatus:v});}}),el(TG,{label:'Output OpeningHours JSON-LD',checked:!!a.enableSchema,onChange:function(v){p.setAttributes({enableSchema:v});}}))),el('div',bp,el('strong',null,a.heading),el('p',{style:{margin:'0.25rem 0 0',opacity:0.75}},(a.days||[]).length+' days configured')));},save:function(){return null;}});})(window.wp);}
if((!E||E["callout"]!==false)){(function (wp) {
  var el = wp.element.createElement;
  var InspectorControls = wp.blockEditor.InspectorControls;
  var useBlockProps = wp.blockEditor.useBlockProps;
  var PanelBody = wp.components.PanelBody;
  var SelectControl = wp.components.SelectControl;
  var TextControl = wp.components.TextControl;
  var TextareaControl = wp.components.TextareaControl;

  wp.blocks.registerBlockType('shadcn-blocks/callout', {
    edit: function (props) {
      var a = props.attributes;
      var blockProps = useBlockProps({ className: 'bcx-callout bcx-callout--' + (a.variant || 'info') });
      return el(wp.element.Fragment, null,
        el(InspectorControls, null,
          el(PanelBody, { title: 'Callout Settings', initialOpen: true },
            el(SelectControl, {
              label: 'Variant',
              value: a.variant,
              options: [
                { label: 'Info', value: 'info' },
                { label: 'Tip', value: 'tip' },
                { label: 'Success', value: 'success' },
                { label: 'Warning', value: 'warning' },
                { label: 'Destructive', value: 'destructive' }
              ],
              onChange: function (v) { props.setAttributes({ variant: v }); }
            }),
            el(TextControl, { label: 'Title', value: a.title, onChange: function (v) { props.setAttributes({ title: v }); } }),
            el(TextareaControl, { label: 'Content', value: a.content, onChange: function (v) { props.setAttributes({ content: v }); } })
          )
        ),
        el('aside', blockProps,
          a.title ? el('p', { className: 'bcx-callout__title' }, a.title) : null,
          el('div', { className: 'bcx-callout__body' }, a.content)
        )
      );
    },
    save: function () { return null; }
  });
})(window.wp);}
if((!E||E["code-block"]!==false)){(()=>{"use strict";const e=window.wp.blocks,n=window.wp.i18n,o=window.wp.blockEditor,s=window.wp.components,l=window.ReactJSXRuntime,t=JSON.parse('{"UU":"shadcn-blocks/code-block"}');(0,e.registerBlockType)(t.UU,{edit:function({attributes:e,setAttributes:t}){const{filename:a,language:c,code:r,gistUrl:d,showCopy:i}=e,b=(0,o.useBlockProps)({className:"bcx-card bcx-code-block"});return(0,l.jsxs)(l.Fragment,{children:[(0,l.jsx)(o.InspectorControls,{children:(0,l.jsxs)(s.PanelBody,{title:(0,n.__)("Code Block Settings","shadcn-blocks"),children:[(0,l.jsx)(s.TextControl,{label:(0,n.__)("Filename Header","shadcn-blocks"),value:a,onChange:e=>t({filename:e})}),(0,l.jsx)(s.TextControl,{label:(0,n.__)("Language Badge","shadcn-blocks"),value:c,onChange:e=>t({language:e})}),(0,l.jsx)(s.TextareaControl,{label:(0,n.__)("Code Content","shadcn-blocks"),rows:8,value:r,onChange:e=>t({code:e})}),(0,l.jsx)(s.TextControl,{label:(0,n.__)("Or GitHub Gist URL (optional)","shadcn-blocks"),value:d,onChange:e=>t({gistUrl:e})}),(0,l.jsx)(s.ToggleControl,{label:(0,n.__)("Show Copy Button","shadcn-blocks"),checked:i,onChange:e=>t({showCopy:e})})]})}),(0,l.jsxs)("div",{...b,children:[(0,l.jsxs)("div",{style:{display:"flex",justifyContent:"space-between",alignItems:"center",padding:"0.5rem 0.875rem",borderBottom:"1px solid var(--border)",background:"var(--muted)"},children:[(0,l.jsx)("span",{style:{fontFamily:"var(--font-mono)",fontSize:"0.8125rem"},children:a||d}),(0,l.jsxs)("div",{style:{display:"flex",gap:6,alignItems:"center"},children:[c&&(0,l.jsx)("span",{className:"bcx-badge",children:c}),i&&(0,l.jsx)("span",{className:"bcx-btn bcx-btn--outline bcx-btn--sm",children:(0,n.__)("Copy","shadcn-blocks")})]})]}),(0,l.jsx)("pre",{style:{margin:0,padding:"1rem",overflow:"auto",fontFamily:"var(--font-mono)",fontSize:"0.8125rem"},children:(0,l.jsx)("code",{children:d?`Gist: ${d}`:r})})]})]})},save:()=>null})})();}
if((!E||E["comparison-table"]!==false)){(function (wp) {
  var el = wp.element.createElement;
  var useBlockProps = wp.blockEditor.useBlockProps;

  wp.blocks.registerBlockType('shadcn-blocks/comparison-table', {
    edit: function (props) {
      var a = props.attributes;
      var cols = Array.isArray(a.columns) ? a.columns : [];
      var rows = Array.isArray(a.rows) ? a.rows : [];
      var blockProps = useBlockProps({ className: 'bcx-comparison-wrap' });
      return el('div', blockProps,
        el('table', { className: 'bcx-comparison-table' },
          el('thead', null, el('tr', null, cols.map(function (c, i) { return el('th', { key: i }, c); }))),
          el('tbody', null, rows.map(function (r, ri) {
            return el('tr', { key: ri }, r.map(function (cell, ci) {
              return el(ci === 0 ? 'th' : 'td', { key: ci }, cell === 'yes' ? '✓' : cell === 'no' ? '—' : cell);
            }));
          }))
        )
      );
    },
    save: function () { return null; }
  });
})(window.wp);}
if((!E||E["countdown"]!==false)){(()=>{"use strict";const e=window.wp.blocks,n=window.wp.i18n,s=window.wp.blockEditor,l=window.wp.components,o=window.ReactJSXRuntime,a=JSON.parse('{"UU":"shadcn-blocks/countdown"}');(0,e.registerBlockType)(a.UU,{edit:function({attributes:e,setAttributes:a}){const{mode:r,targetDate:t,evergreenHours:c,expiryAction:i,expiryMessage:d,redirectUrl:x}=e,u=(0,s.useBlockProps)({className:"bcx-countdown-wrap"});return(0,o.jsxs)(o.Fragment,{children:[(0,o.jsx)(s.InspectorControls,{children:(0,o.jsxs)(l.PanelBody,{title:(0,n.__)("Countdown Settings","shadcn-blocks"),children:[(0,o.jsx)(l.SelectControl,{label:(0,n.__)("Timer Mode","shadcn-blocks"),value:r,options:[{label:"Evergreen (Per Visitor)",value:"evergreen"},{label:"Fixed Date (ISO 8601)",value:"fixed"}],onChange:e=>a({mode:e})}),"fixed"===r?(0,o.jsx)(l.TextControl,{label:(0,n.__)("Target Date (ISO)","shadcn-blocks"),value:t,onChange:e=>a({targetDate:e})}):(0,o.jsx)(l.RangeControl,{label:(0,n.__)("Evergreen Duration (Hours)","shadcn-blocks"),value:c,min:1,max:720,onChange:e=>a({evergreenHours:e})}),(0,o.jsx)(l.SelectControl,{label:(0,n.__)("On Expiry","shadcn-blocks"),value:i,options:[{label:"Show Expiry Message",value:"message"},{label:"Hide Timer",value:"hide"},{label:"Redirect URL",value:"redirect"}],onChange:e=>a({expiryAction:e})}),"message"===i&&(0,o.jsx)(l.TextControl,{label:(0,n.__)("Expiry Message","shadcn-blocks"),value:d,onChange:e=>a({expiryMessage:e})}),"redirect"===i&&(0,o.jsx)(l.TextControl,{label:(0,n.__)("Redirect URL","shadcn-blocks"),value:x,onChange:e=>a({redirectUrl:e})})]})}),(0,o.jsx)("div",{...u,children:(0,o.jsx)("div",{className:"bcx-countdown",children:[["02","Days"],["14","Hours"],["36","Mins"],["48","Secs"]].map(([e,n])=>(0,o.jsxs)("div",{className:"bcx-countdown__cell",children:[(0,o.jsx)("span",{className:"bcx-countdown__num",children:e}),(0,o.jsx)("span",{className:"bcx-countdown__label",children:n})]},n))})})]})},save:()=>null})})();}
if((!E||E["counter"]!==false)){(()=>{"use strict";const e=window.wp.blocks,l=window.wp.i18n,n=window.wp.blockEditor,s=window.wp.components,a=window.ReactJSXRuntime,o=JSON.parse('{"UU":"shadcn-blocks/counter"}');(0,e.registerBlockType)(o.UU,{edit:function({attributes:e,setAttributes:o}){const{target:r,prefix:t,suffix:c,decimals:i,label:b,visualMode:d,progressPct:u}=e,x=(0,n.useBlockProps)({className:"bcx-card bcx-card__inner bcx-counter"});return(0,a.jsxs)(a.Fragment,{children:[(0,a.jsx)(n.InspectorControls,{children:(0,a.jsxs)(s.PanelBody,{title:(0,l.__)("Stat Counter Settings","shadcn-blocks"),children:[(0,a.jsx)(s.TextControl,{label:(0,l.__)("Target Number","shadcn-blocks"),type:"number",value:r,onChange:e=>o({target:Number(e)||0})}),(0,a.jsx)(s.TextControl,{label:(0,l.__)("Prefix","shadcn-blocks"),value:t,onChange:e=>o({prefix:e})}),(0,a.jsx)(s.TextControl,{label:(0,l.__)("Suffix","shadcn-blocks"),value:c,onChange:e=>o({suffix:e})}),(0,a.jsx)(s.RangeControl,{label:(0,l.__)("Decimal Places","shadcn-blocks"),value:i,min:0,max:3,onChange:e=>o({decimals:e})}),(0,a.jsx)(s.TextControl,{label:(0,l.__)("Label","shadcn-blocks"),value:b,onChange:e=>o({label:e})}),(0,a.jsx)(s.SelectControl,{label:(0,l.__)("Progress Visual","shadcn-blocks"),value:d,options:[{label:"None",value:"none"},{label:"Linear Bar",value:"bar"},{label:"SVG Circle Ring",value:"ring"}],onChange:e=>o({visualMode:e})}),"none"!==d&&(0,a.jsx)(s.RangeControl,{label:(0,l.__)("Progress (%)","shadcn-blocks"),value:u,min:0,max:100,onChange:e=>o({progressPct:e})})]})}),(0,a.jsxs)("div",{...x,children:[(0,a.jsx)("div",{className:"bcx-counter__val",children:`${t}${Number(r).toFixed(i)}${c}`}),(0,a.jsx)("div",{style:{fontSize:"0.875rem",color:"var(--muted-foreground)"},children:b})]})]})},save:()=>null})})();}
if((!E||E["cta"]!==false)){(()=>{"use strict";const e=window.wp.blocks,a=window.wp.i18n,l=window.wp.blockEditor,n=window.wp.components,t=window.ReactJSXRuntime,s=JSON.parse('{"UU":"shadcn-blocks/cta"}');(0,e.registerBlockType)(s.UU,{edit:function({attributes:e,setAttributes:s}){const{eyebrow:o,title:r,description:c,primaryLabel:i,primaryUrl:d,secondaryLabel:b,secondaryUrl:x,layout:u,surface:h}=e,p=`bcx-cta bcx-cta--${u} bcx-cta--${h}`,y=(0,l.useBlockProps)({className:p});return(0,t.jsxs)(t.Fragment,{children:[(0,t.jsx)(l.InspectorControls,{children:(0,t.jsxs)(n.PanelBody,{title:(0,a.__)("CTA Settings","shadcn-blocks"),children:[(0,t.jsx)(n.SelectControl,{label:(0,a.__)("Layout","shadcn-blocks"),value:u,options:[{label:"Split",value:"split"},{label:"Centered",value:"centered"}],onChange:e=>s({layout:e})}),(0,t.jsx)(n.SelectControl,{label:(0,a.__)("Surface","shadcn-blocks"),value:h,options:[{label:"Card",value:"card"},{label:"Muted",value:"muted"},{label:"Primary",value:"primary"}],onChange:e=>s({surface:e})}),(0,t.jsx)(n.TextControl,{label:(0,a.__)("Eyebrow","shadcn-blocks"),value:o,onChange:e=>s({eyebrow:e})}),(0,t.jsx)(n.TextControl,{label:(0,a.__)("Primary Button Label","shadcn-blocks"),value:i,onChange:e=>s({primaryLabel:e})}),(0,t.jsx)(n.TextControl,{label:(0,a.__)("Primary Button URL","shadcn-blocks"),value:d,onChange:e=>s({primaryUrl:e})}),(0,t.jsx)(n.TextControl,{label:(0,a.__)("Secondary Button Label","shadcn-blocks"),value:b,onChange:e=>s({secondaryLabel:e})}),(0,t.jsx)(n.TextControl,{label:(0,a.__)("Secondary Button URL","shadcn-blocks"),value:x,onChange:e=>s({secondaryUrl:e})})]})}),(0,t.jsxs)("div",{...y,children:[(0,t.jsxs)("div",{style:{maxWidth:"40rem",marginInline:"centered"===u?"auto":void 0},children:[o&&(0,t.jsx)("span",{className:"bcx-eyebrow",style:{marginBottom:10},children:o}),(0,t.jsx)(l.RichText,{tagName:"h2",className:"bcx-heading bcx-heading--md",value:r,onChange:e=>s({title:e})}),(0,t.jsx)(l.RichText,{tagName:"p",style:{margin:"0.5rem 0 0",opacity:.85},value:c,onChange:e=>s({description:e})})]}),(0,t.jsxs)("div",{style:{display:"flex",gap:10,justifyContent:"centered"===u?"center":"flex-start",marginTop:"centered"===u?20:0,flexWrap:"wrap"},children:[i&&(0,t.jsx)("span",{className:"bcx-btn",children:i}),b&&(0,t.jsx)("span",{className:"bcx-btn bcx-btn--outline",children:b})]})]})]})},save:()=>null})})();}
if((!E||E["data-table"]!==false)){(()=>{"use strict";const e=window.wp.blocks,s=window.wp.i18n,a=window.wp.blockEditor,l=window.wp.components,t=window.ReactJSXRuntime,n=JSON.parse('{"UU":"shadcn-blocks/data-table"}');(0,e.registerBlockType)(n.UU,{edit:function({attributes:e,setAttributes:n}){const{headers:o,rows:r,searchable:c,sortable:i,striped:d,stickyHeader:h}=e,b=(0,a.useBlockProps)({className:"bcx-data-table"}),p=r.map(e=>e.join(" | ")).join("\n");return(0,t.jsxs)(t.Fragment,{children:[(0,t.jsx)(a.InspectorControls,{children:(0,t.jsxs)(l.PanelBody,{title:(0,s.__)("Data Table Settings","shadcn-blocks"),children:[(0,t.jsx)(l.ToggleControl,{label:(0,s.__)("Enable Search Input","shadcn-blocks"),checked:c,onChange:e=>n({searchable:e})}),(0,t.jsx)(l.ToggleControl,{label:(0,s.__)("Enable Column Sorting","shadcn-blocks"),checked:i,onChange:e=>n({sortable:e})}),(0,t.jsx)(l.ToggleControl,{label:(0,s.__)("Striped Rows","shadcn-blocks"),checked:d,onChange:e=>n({striped:e})}),(0,t.jsx)(l.ToggleControl,{label:(0,s.__)("Sticky Header","shadcn-blocks"),checked:h,onChange:e=>n({stickyHeader:e})}),(0,t.jsx)(l.TextareaControl,{label:(0,s.__)("Headers (comma-separated)","shadcn-blocks"),value:o.join(", "),onChange:e=>n({headers:e.split(",").map(e=>e.trim()).filter(Boolean)})}),(0,t.jsx)(l.TextareaControl,{label:(0,s.__)('Rows (one row per line, pipe-separated "|")',"shadcn-blocks"),rows:6,value:p,onChange:e=>n({rows:e.split("\n").filter(e=>""!==e.trim()).map(e=>e.split("|").map(e=>e.trim()))})})]})}),(0,t.jsxs)("div",{...b,children:[c&&(0,t.jsx)("input",{type:"search",className:"bcx-input",style:{maxWidth:280,marginBottom:12},placeholder:(0,s.__)("Filter rows...","shadcn-blocks"),readOnly:!0}),(0,t.jsx)("div",{className:"bcx-table-wrap",children:(0,t.jsxs)("table",{className:"bcx-table"+(d?" bcx-table--striped":""),children:[(0,t.jsx)("thead",{children:(0,t.jsx)("tr",{children:o.map((e,s)=>(0,t.jsxs)("th",{children:[e,i?" ↕":""]},s))})}),(0,t.jsx)("tbody",{children:r.map((e,s)=>(0,t.jsx)("tr",{children:o.map((s,a)=>(0,t.jsx)("td",{children:e[a]||""},a))},s))})]})})]})]})},save:()=>null})})();}
if((!E||E["drawer"]!==false)){(function (wp) {
  var el = wp.element.createElement;
  var InspectorControls = wp.blockEditor.InspectorControls;
  var InnerBlocks = wp.blockEditor.InnerBlocks;
  var useBlockProps = wp.blockEditor.useBlockProps;
  var PanelBody = wp.components.PanelBody;
  var SelectControl = wp.components.SelectControl;
  var TextControl = wp.components.TextControl;

  wp.blocks.registerBlockType('shadcn-blocks/drawer', {
    edit: function (props) {
      var a = props.attributes;
      var blockProps = useBlockProps({ className: 'bcx-drawer-editor bcx-card bcx-card__inner' });
      return el(wp.element.Fragment, null,
        el(InspectorControls, null,
          el(PanelBody, { title: 'Drawer Settings', initialOpen: true },
            el(TextControl, { label: 'Trigger Button Label', value: a.triggerLabel || '', onChange: function (v) { props.setAttributes({ triggerLabel: v }); } }),
            el(SelectControl, {
              label: 'Trigger Style',
              value: a.triggerVariant || 'outline',
              options: [
                { label: 'Primary', value: 'primary' },
                { label: 'Outline', value: 'outline' },
                { label: 'Ghost', value: 'ghost' }
              ],
              onChange: function (v) { props.setAttributes({ triggerVariant: v }); }
            }),
            el(SelectControl, {
              label: 'Slide-In Side (RTL-aware)',
              value: a.side || 'end',
              options: [
                { label: 'Inline End (Right LTR / Left RTL)', value: 'end' },
                { label: 'Inline Start (Left LTR / Right RTL)', value: 'start' },
                { label: 'Bottom Sheet', value: 'bottom' }
              ],
              onChange: function (v) { props.setAttributes({ side: v }); }
            }),
            el(TextControl, { label: 'Drawer Title', value: a.title || '', onChange: function (v) { props.setAttributes({ title: v }); } }),
            el(TextControl, { label: 'Description', value: a.description || '', onChange: function (v) { props.setAttributes({ description: v }); } })
          )
        ),
        el('div', blockProps,
          el('div', { style: { display: 'flex', justifyContent: 'space-between', alignItems: 'center', marginBottom: '0.75rem' } },
            el('strong', null, 'Drawer: ' + (a.title || a.triggerLabel || 'Sheet')),
            el('span', { className: 'bcx-badge bcx-badge--secondary' }, a.side || 'end')
          ),
          el(InnerBlocks, null)
        )
      );
    },
    save: function () { return el(InnerBlocks.Content, null); }
  });
})(window.wp);}
if((!E||E["dynamic-list"]!==false)){(()=>{"use strict";const e=window.wp.blocks,a=window.wp.i18n,l=window.wp.blockEditor,s=window.wp.components,o=window.ReactJSXRuntime,t=JSON.parse('{"UU":"shadcn-blocks/dynamic-list"}');(0,e.registerBlockType)(t.UU,{edit:function({attributes:e,setAttributes:t}){const{source:n,key:c,subKey:r,display:i}=e,d=(0,l.useBlockProps)({style:{display:"flex",gap:8,flexWrap:"wrap"}});return(0,o.jsxs)(o.Fragment,{children:[(0,o.jsx)(l.InspectorControls,{children:(0,o.jsxs)(s.PanelBody,{title:(0,a.__)("Dynamic List Source","shadcn-blocks"),children:[(0,o.jsx)(s.SelectControl,{label:(0,a.__)("Source","shadcn-blocks"),value:n,options:[{label:"Post Categories",value:"categories"},{label:"Post Tags",value:"tags"},{label:"Custom Taxonomy",value:"taxonomy"},{label:"Post Meta (comma/array)",value:"post_meta"},{label:"ACF Repeater",value:"acf_repeater"},{label:"Meta Box Group",value:"metabox_group"}],onChange:e=>t({source:e})}),["taxonomy","post_meta","acf_repeater","metabox_group"].includes(n)&&(0,o.jsx)(s.TextControl,{label:(0,a.__)("Taxonomy / Field Key","shadcn-blocks"),value:c,onChange:e=>t({key:e})}),["acf_repeater","metabox_group"].includes(n)&&(0,o.jsx)(s.TextControl,{label:(0,a.__)("Repeater Subfield Key","shadcn-blocks"),value:r,onChange:e=>t({subKey:e})}),(0,o.jsx)(s.SelectControl,{label:(0,a.__)("Display Style","shadcn-blocks"),value:i,options:[{label:"Badges",value:"badges"},{label:"Bulleted List",value:"list"},{label:"Cards",value:"cards"}],onChange:e=>t({display:e})})]})}),(0,o.jsxs)("div",{...d,children:[(0,o.jsx)("span",{className:"bcx-badge",children:`${n}: Item 1`}),(0,o.jsx)("span",{className:"bcx-badge bcx-badge--secondary",children:`${n}: Item 2`}),(0,o.jsx)("span",{className:"bcx-badge bcx-badge--outline",children:`${n}: Item 3`})]})]})},save:()=>null})})();}
if((!E||E["embed-lite"]!==false)){(function (wp) {
  var el = wp.element.createElement;
  var InspectorControls = wp.blockEditor.InspectorControls;
  var useBlockProps = wp.blockEditor.useBlockProps;
  var PanelBody = wp.components.PanelBody;
  var TextControl = wp.components.TextControl;

  wp.blocks.registerBlockType('shadcn-blocks/embed-lite', {
    edit: function (props) {
      var a = props.attributes;
      var blockProps = useBlockProps({ className: 'bcx-embed-lite' });
      return el(wp.element.Fragment, null,
        el(InspectorControls, null,
          el(PanelBody, { title: 'Video Embed Settings', initialOpen: true },
            el(TextControl, { label: 'YouTube or Vimeo URL', value: a.url, onChange: function (v) { props.setAttributes({ url: v }); } }),
            el(TextControl, { label: 'Poster Image URL (optional)', value: a.posterUrl, onChange: function (v) { props.setAttributes({ posterUrl: v }); } }),
            el(TextControl, { label: 'Accessible Title', value: a.title, onChange: function (v) { props.setAttributes({ title: v }); } })
          )
        ),
        el('div', blockProps,
          el('p', { style: { padding: '2rem', textAlign: 'center', margin: 0, color: 'var(--muted-foreground)' } }, a.url ? 'Lite Embed: ' + a.url : 'Paste a YouTube or Vimeo URL in block settings.')
        )
      );
    },
    save: function () { return null; }
  });
})(window.wp);}
if((!E||E["empty-state"]!==false)){(()=>{"use strict";const e=window.wp.blocks,n=window.wp.i18n,a=window.wp.blockEditor,s=window.wp.components,l=window.ReactJSXRuntime,o=JSON.parse('{"UU":"shadcn-blocks/empty-state"}');(0,e.registerBlockType)(o.UU,{edit:function({attributes:e,setAttributes:o}){const{icon:t,title:c,description:r,primaryLabel:i,primaryUrl:d,secondaryLabel:b,secondaryUrl:h,dashed:x}=e,p=window.shadcnBlocksConfig&&window.shadcnBlocksConfig.icons||["layers","sparkles","search","bookmark"],m=(0,a.useBlockProps)({className:"bcx-empty"+(x?" bcx-empty--dashed":"")});return(0,l.jsxs)(l.Fragment,{children:[(0,l.jsx)(a.InspectorControls,{children:(0,l.jsxs)(s.PanelBody,{title:(0,n.__)("Empty State Settings","shadcn-blocks"),children:[(0,l.jsx)(s.SelectControl,{label:(0,n.__)("Icon","shadcn-blocks"),value:t,options:p.map(e=>({label:e,value:e})),onChange:e=>o({icon:e})}),(0,l.jsx)(s.ToggleControl,{label:(0,n.__)("Dashed Border","shadcn-blocks"),checked:x,onChange:e=>o({dashed:e})}),(0,l.jsx)(s.TextControl,{label:(0,n.__)("Primary Label","shadcn-blocks"),value:i,onChange:e=>o({primaryLabel:e})}),(0,l.jsx)(s.TextControl,{label:(0,n.__)("Primary URL","shadcn-blocks"),value:d,onChange:e=>o({primaryUrl:e})}),(0,l.jsx)(s.TextControl,{label:(0,n.__)("Secondary Label","shadcn-blocks"),value:b,onChange:e=>o({secondaryLabel:e})}),(0,l.jsx)(s.TextControl,{label:(0,n.__)("Secondary URL","shadcn-blocks"),value:h,onChange:e=>o({secondaryUrl:e})})]})}),(0,l.jsxs)("div",{...m,children:[(0,l.jsx)("span",{className:"bcx-icon-badge","aria-hidden":"true",children:"□"}),(0,l.jsx)(a.RichText,{tagName:"h3",style:{margin:0,fontSize:"1.125rem"},value:c,onChange:e=>o({title:e})}),(0,l.jsx)(a.RichText,{tagName:"p",style:{margin:0,fontSize:"0.875rem",color:"var(--muted-foreground)",maxWidth:420},value:r,onChange:e=>o({description:e})}),(0,l.jsxs)("div",{style:{display:"flex",gap:8,flexWrap:"wrap",justifyContent:"center"},children:[i&&(0,l.jsx)("span",{className:"bcx-btn bcx-btn--sm",children:i}),b&&(0,l.jsx)("span",{className:"bcx-btn bcx-btn--outline bcx-btn--sm",children:b})]})]})]})},save:()=>null})})();}
if((!E||E["enhanced-text"]!==false)){(()=>{"use strict";const e=window.wp.blocks,l=window.wp.i18n,o=window.wp.blockEditor,t=window.wp.components,n=window.ReactJSXRuntime,a=JSON.parse('{"UU":"shadcn-blocks/enhanced-text"}');(0,e.registerBlockType)(a.UU,{edit:function({attributes:e,setAttributes:a}){const{content:c,columns:s,columnRule:i,dropCap:r,variant:d}=e,h=["bcx-etext",`bcx-etext--${d}`,r?"bcx-etext--dropcap":"",i?"bcx-etext--rule":""].filter(Boolean).join(" "),u=(0,o.useBlockProps)({className:h,style:{"--bcx-text-cols":s}});return(0,n.jsxs)(n.Fragment,{children:[(0,n.jsx)(o.InspectorControls,{children:(0,n.jsxs)(t.PanelBody,{title:(0,l.__)("Editorial Text Settings","shadcn-blocks"),children:[(0,n.jsx)(t.SelectControl,{label:(0,l.__)("Style Variant","shadcn-blocks"),value:d,options:[{label:"Plain Editorial",value:"plain"},{label:"Lead Paragraph",value:"lead"},{label:"Highlight Callout Box",value:"highlight"}],onChange:e=>a({variant:e})}),(0,n.jsx)(t.RangeControl,{label:(0,l.__)("Columns","shadcn-blocks"),value:s,min:1,max:3,onChange:e=>a({columns:e})}),s>1&&(0,n.jsx)(t.ToggleControl,{label:(0,l.__)("Show Column Divider Rule","shadcn-blocks"),checked:i,onChange:e=>a({columnRule:e})}),(0,n.jsx)(t.ToggleControl,{label:(0,l.__)("Drop Cap First Letter","shadcn-blocks"),checked:r,onChange:e=>a({dropCap:e})})]})}),(0,n.jsx)(o.RichText,{tagName:"div",...u,value:c,onChange:e=>a({content:e}),placeholder:(0,l.__)("Write editorial copy...","shadcn-blocks")})]})},save:()=>null})})();}
if((!E||E["events"]!==false)){(()=>{"use strict";const e=window.wp.blocks,n=window.wp.i18n,l=window.wp.blockEditor,t=window.wp.components,s=window.ReactJSXRuntime,a=JSON.parse('{"UU":"shadcn-blocks/events"}');(0,e.registerBlockType)(a.UU,{edit:function({attributes:e,setAttributes:a}){const{mode:o,icalUrl:i,maxEvents:c,items:d}=e,r=(0,l.useBlockProps)({style:{display:"grid",gap:12}}),x=(e,n,l)=>a({items:d.map((t,s)=>s===e?{...t,[n]:l}:t)});return(0,s.jsxs)(s.Fragment,{children:[(0,s.jsxs)(l.InspectorControls,{children:[(0,s.jsxs)(t.PanelBody,{title:(0,n.__)("Events Source","shadcn-blocks"),children:[(0,s.jsx)(t.SelectControl,{label:(0,n.__)("Mode","shadcn-blocks"),value:o,options:[{label:"Manual Entries",value:"manual"},{label:"External iCal (.ics) Feed",value:"ical"}],onChange:e=>a({mode:e})}),"ical"===o&&(0,s.jsxs)(s.Fragment,{children:[(0,s.jsx)(t.TextControl,{label:(0,n.__)("iCal Feed URL (.ics)","shadcn-blocks"),value:i,onChange:e=>a({icalUrl:e})}),(0,s.jsx)(t.RangeControl,{label:(0,n.__)("Max Events","shadcn-blocks"),value:c,min:1,max:20,onChange:e=>a({maxEvents:e})})]}),(0,s.jsx)(t.ToggleControl,{label:(0,n.__)("Output Event JSON-LD Schema","shadcn-blocks"),checked:!!e.enableSchema,onChange:e=>a({enableSchema:e})})]}),"manual"===o&&(0,s.jsxs)(t.PanelBody,{title:(0,n.__)("Event Items","shadcn-blocks"),children:[d.map((e,l)=>(0,s.jsxs)("div",{style:{borderBottom:"1px solid #ddd",paddingBottom:8,marginBottom:8},children:[(0,s.jsx)(t.TextControl,{label:(0,n.__)("Date","shadcn-blocks"),value:e.date,onChange:e=>x(l,"date",e)}),(0,s.jsx)(t.TextControl,{label:(0,n.__)("Time","shadcn-blocks"),value:e.time,onChange:e=>x(l,"time",e)}),(0,s.jsx)(t.TextControl,{label:(0,n.__)("Title","shadcn-blocks"),value:e.title,onChange:e=>x(l,"title",e)}),(0,s.jsx)(t.TextControl,{label:(0,n.__)("Location","shadcn-blocks"),value:e.location,onChange:e=>x(l,"location",e)}),(0,s.jsx)(t.TextControl,{label:(0,n.__)("Link URL","shadcn-blocks"),value:e.url||"",onChange:e=>x(l,"url",e)}),(0,s.jsx)(t.Button,{isDestructive:!0,variant:"link",onClick:()=>a({items:d.filter((e,n)=>n!==l)}),children:(0,n.__)("Remove","shadcn-blocks")})]},l)),(0,s.jsx)(t.Button,{variant:"secondary",onClick:()=>a({items:[...d,{date:"2027-04-10",time:"09:00 AM",title:"New Event",location:"Online",url:""}]}),children:(0,n.__)("Add Event","shadcn-blocks")})]})]}),(0,s.jsx)("div",{...r,children:"ical"===o?(0,s.jsx)("div",{className:"bcx-card bcx-card__inner",children:`iCal Feed: ${i||"Enter .ics URL in inspector"}`}):d.map((e,n)=>(0,s.jsx)("div",{className:"bcx-card bcx-card__inner",style:{display:"flex",justifyContent:"space-between",alignItems:"center",gap:12},children:(0,s.jsxs)("div",{children:[(0,s.jsx)("strong",{children:e.title}),(0,s.jsx)("div",{style:{fontSize:"0.8125rem",color:"var(--muted-foreground)"},children:`${e.date} · ${e.time} · ${e.location}`})]})},n))})]})},save:()=>null})})();}
if((!E||E["features"]!==false)){(()=>{"use strict";const e=window.wp.blocks,l=window.wp.i18n,n=window.wp.blockEditor,s=window.wp.components,a=window.ReactJSXRuntime,t=JSON.parse('{"UU":"shadcn-blocks/features"}');(0,e.registerBlockType)(t.UU,{edit:function({attributes:e,setAttributes:t}){const{columns:o,surface:c,items:i}=e,r=(0,n.useBlockProps)({className:"bcx-row",style:{"--bcx-cols-desktop":`repeat(${o}, minmax(0, 1fr))`,"--bcx-cols-tablet":"repeat(2, minmax(0, 1fr))","--bcx-cols-mobile":"1fr"}}),d=(e,l,n)=>t({items:i.map((s,a)=>a===e?{...s,[l]:n}:s)});return(0,a.jsxs)(a.Fragment,{children:[(0,a.jsxs)(n.InspectorControls,{children:[(0,a.jsxs)(s.PanelBody,{title:(0,l.__)("Features Grid Settings","shadcn-blocks"),children:[(0,a.jsx)(s.RangeControl,{label:(0,l.__)("Desktop Columns","shadcn-blocks"),value:o,min:1,max:4,onChange:e=>t({columns:e})}),(0,a.jsx)(s.SelectControl,{label:(0,l.__)("Item Surface","shadcn-blocks"),value:c,options:[{label:"Cards",value:"card"},{label:"Flush",value:"flush"}],onChange:e=>t({surface:e})})]}),(0,a.jsxs)(s.PanelBody,{title:(0,l.__)("Feature Items","shadcn-blocks"),children:[i.map((e,n)=>(0,a.jsxs)("div",{style:{borderBottom:"1px solid #ddd",paddingBottom:10,marginBottom:10},children:[(0,a.jsx)(s.TextControl,{label:(0,l.__)("Icon (Lucide)","shadcn-blocks"),value:e.icon,onChange:e=>d(n,"icon",e)}),(0,a.jsx)(s.TextControl,{label:(0,l.__)("Badge (optional)","shadcn-blocks"),value:e.badge||"",onChange:e=>d(n,"badge",e)}),(0,a.jsx)(s.TextControl,{label:(0,l.__)("Title","shadcn-blocks"),value:e.title,onChange:e=>d(n,"title",e)}),(0,a.jsx)(s.TextareaControl,{label:(0,l.__)("Description","shadcn-blocks"),value:e.description,onChange:e=>d(n,"description",e)}),(0,a.jsx)(s.TextControl,{label:(0,l.__)("Link Label","shadcn-blocks"),value:e.linkLabel||"",onChange:e=>d(n,"linkLabel",e)}),(0,a.jsx)(s.TextControl,{label:(0,l.__)("Link URL","shadcn-blocks"),value:e.linkUrl||"",onChange:e=>d(n,"linkUrl",e)}),(0,a.jsx)(s.Button,{isDestructive:!0,variant:"link",onClick:()=>t({items:i.filter((e,l)=>l!==n)}),children:(0,l.__)("Remove","shadcn-blocks")})]},n)),(0,a.jsx)(s.Button,{variant:"secondary",onClick:()=>t({items:[...i,{icon:"sparkles",badge:"",title:"New Feature",description:"Feature description.",linkLabel:"",linkUrl:""}]}),children:(0,l.__)("Add Feature","shadcn-blocks")})]})]}),(0,a.jsx)("div",{...r,children:i.map((e,l)=>(0,a.jsxs)("article",{className:"card"===c?"bcx-card bcx-card--hover bcx-card__inner":"",style:{display:"flex",flexDirection:"column",gap:"0.625rem"},children:[(0,a.jsxs)("div",{style:{display:"flex",justifyContent:"space-between",alignItems:"center"},children:[(0,a.jsx)("span",{className:"bcx-icon-badge","aria-hidden":"true",children:"✦"}),e.badge&&(0,a.jsx)("span",{className:"bcx-badge bcx-badge--secondary",children:e.badge})]}),(0,a.jsx)("strong",{style:{fontSize:"1.05rem"},children:e.title}),(0,a.jsx)("p",{style:{margin:0,fontSize:"0.875rem",color:"var(--muted-foreground)"},children:e.description})]},l))})]})},save:()=>null})})();}
if((!E||E["flip-card"]!==false)){(function(wp){var el=wp.element.createElement,IC=wp.blockEditor.InspectorControls,ubp=wp.blockEditor.useBlockProps,PB=wp.components.PanelBody,TC=wp.components.TextControl,RC=wp.components.RangeControl;wp.blocks.registerBlockType('shadcn-blocks/flip-card',{edit:function(p){var a=p.attributes,bp=ubp({className:'bcx-card bcx-card__inner'});return el(wp.element.Fragment,null,el(IC,null,el(PB,{title:'Front Face',initialOpen:true},el(TC,{label:'Badge',value:a.frontBadge,onChange:function(v){p.setAttributes({frontBadge:v});}}),el(TC,{label:'Title',value:a.frontTitle,onChange:function(v){p.setAttributes({frontTitle:v});}}),el(TC,{label:'Description',value:a.frontText,onChange:function(v){p.setAttributes({frontText:v});}}),el(RC,{label:'Min Height (px)',value:a.minHeight,min:160,max:560,onChange:function(v){p.setAttributes({minHeight:v});}})),el(PB,{title:'Back Face',initialOpen:false},el(TC,{label:'Back Title',value:a.backTitle,onChange:function(v){p.setAttributes({backTitle:v});}}),el(TC,{label:'Back Text',value:a.backText,onChange:function(v){p.setAttributes({backText:v});}}),el(TC,{label:'CTA Label',value:a.ctaLabel,onChange:function(v){p.setAttributes({ctaLabel:v});}}),el(TC,{label:'CTA URL',value:a.ctaUrl,onChange:function(v){p.setAttributes({ctaUrl:v});}}))),el('div',bp,el('strong',null,a.frontTitle),el('p',{style:{margin:'0.25rem 0 0',opacity:0.75}},a.frontText+' → Back: '+a.backTitle)));},save:function(){return null;}});})(window.wp);}
if((!E||E["form"]!==false)){(()=>{"use strict";const e=window.wp.blocks,l=window.wp.i18n,a=window.wp.blockEditor,o=window.wp.components,s=window.ReactJSXRuntime,n=JSON.parse('{"UU":"shadcn-blocks/form"}');(0,e.registerBlockType)(n.UU,{edit:function({attributes:e,setAttributes:n}){const{formId:t,fields:c,submitLabel:d,successMessage:i,recipientEmail:r,webhookUrl:b,redirectUrl:h,saveEntry:u,autoRespond:x,autoRespondSubject:p,autoRespondMessage:m}=e,_=(0,a.useBlockProps)({className:"bcx-card bcx-card__inner"}),v=(e,l,a)=>n({fields:c.map((o,s)=>s===e?{...o,[l]:a}:o)});return(0,s.jsxs)(s.Fragment,{children:[(0,s.jsxs)(a.InspectorControls,{children:[(0,s.jsxs)(o.PanelBody,{title:(0,l.__)("Form Actions & Delivery","shadcn-blocks"),children:[(0,s.jsx)(o.TextControl,{label:(0,l.__)("Form ID","shadcn-blocks"),value:t,onChange:e=>n({formId:e})}),(0,s.jsx)(o.TextControl,{label:(0,l.__)("Submit Button Label","shadcn-blocks"),value:d,onChange:e=>n({submitLabel:e})}),(0,s.jsx)(o.TextControl,{label:(0,l.__)("Success Message","shadcn-blocks"),value:i,onChange:e=>n({successMessage:e})}),(0,s.jsx)(o.TextControl,{label:(0,l.__)("Recipient Email (blank = plugin default)","shadcn-blocks"),value:r,onChange:e=>n({recipientEmail:e})}),(0,s.jsx)(o.TextControl,{label:(0,l.__)("Webhook POST URL (optional)","shadcn-blocks"),value:b,onChange:e=>n({webhookUrl:e})}),(0,s.jsx)(o.TextControl,{label:(0,l.__)("Redirect URL (optional)","shadcn-blocks"),value:h,onChange:e=>n({redirectUrl:e})}),(0,s.jsx)(o.ToggleControl,{label:(0,l.__)("Store Submissions in WP Admin","shadcn-blocks"),checked:u,onChange:e=>n({saveEntry:e})}),(0,s.jsx)(o.ToggleControl,{label:(0,l.__)("Send Auto-Responder Email","shadcn-blocks"),checked:x,onChange:e=>n({autoRespond:e})}),x&&(0,s.jsxs)(s.Fragment,{children:[(0,s.jsx)(o.TextControl,{label:(0,l.__)("Auto-Respond Subject","shadcn-blocks"),value:p,onChange:e=>n({autoRespondSubject:e})}),(0,s.jsx)(o.TextControl,{label:(0,l.__)("Auto-Respond Message","shadcn-blocks"),value:m,onChange:e=>n({autoRespondMessage:e})})]})]}),(0,s.jsxs)(o.PanelBody,{title:(0,l.__)("Form Fields","shadcn-blocks"),children:[c.map((e,a)=>(0,s.jsxs)("div",{style:{borderBottom:"1px solid #ddd",paddingBottom:10,marginBottom:10},children:[(0,s.jsx)(o.TextControl,{label:(0,l.__)("Field Name","shadcn-blocks"),value:e.name,onChange:e=>v(a,"name",e)}),(0,s.jsx)(o.TextControl,{label:(0,l.__)("Label","shadcn-blocks"),value:e.label,onChange:e=>v(a,"label",e)}),(0,s.jsx)(o.SelectControl,{label:(0,l.__)("Type","shadcn-blocks"),value:e.type,options:[{label:"Text",value:"text"},{label:"Email",value:"email"},{label:"Tel",value:"tel"},{label:"URL",value:"url"},{label:"Number",value:"number"},{label:"Date",value:"date"},{label:"Time",value:"time"},{label:"Textarea",value:"textarea"},{label:"Select",value:"select"},{label:"Radio",value:"radio"},{label:"Checkbox (GDPR/Accept)",value:"checkbox"},{label:"Hidden",value:"hidden"}],onChange:e=>v(a,"type",e)}),(0,s.jsx)(o.SelectControl,{label:(0,l.__)("Width","shadcn-blocks"),value:e.width||"full",options:[{label:"Full",value:"full"},{label:"Half",value:"half"}],onChange:e=>v(a,"width",e)}),(0,s.jsx)(o.TextControl,{label:(0,l.__)("Placeholder","shadcn-blocks"),value:e.placeholder||"",onChange:e=>v(a,"placeholder",e)}),("select"===e.type||"radio"===e.type)&&(0,s.jsx)(o.TextControl,{label:(0,l.__)("Options (comma-separated)","shadcn-blocks"),value:e.options||"",onChange:e=>v(a,"options",e)}),(0,s.jsx)(o.TextControl,{label:(0,l.__)("Show If Field Name (optional)","shadcn-blocks"),value:e.showIfField||"",onChange:e=>v(a,"showIfField",e)}),e.showIfField&&(0,s.jsx)(o.TextControl,{label:(0,l.__)("Equals Value","shadcn-blocks"),value:e.showIfValue||"",onChange:e=>v(a,"showIfValue",e)}),(0,s.jsx)(o.ToggleControl,{label:(0,l.__)("Required","shadcn-blocks"),checked:!!e.required,onChange:e=>v(a,"required",e)}),(0,s.jsx)(o.Button,{isDestructive:!0,variant:"link",onClick:()=>n({fields:c.filter((e,l)=>l!==a)}),children:(0,l.__)("Remove Field","shadcn-blocks")})]},a)),(0,s.jsx)(o.Button,{variant:"secondary",onClick:()=>n({fields:[...c,{name:`field_${c.length+1}`,label:"New Field",type:"text",placeholder:"",required:!1,width:"full",options:""}]}),children:(0,l.__)("Add Field","shadcn-blocks")})]})]}),(0,s.jsxs)("div",{..._,children:[(0,s.jsx)("div",{className:"bcx-form-grid",children:c.filter(e=>"hidden"!==e.type).map((e,l)=>(0,s.jsxs)("div",{className:"full"===e.width?"bcx-form-field--full":"",children:[(0,s.jsxs)("span",{className:"bcx-label",children:[e.label,e.required?" *":""]}),"textarea"===e.type?(0,s.jsx)("textarea",{className:"bcx-textarea",rows:"3",placeholder:e.placeholder,readOnly:!0}):(0,s.jsx)("input",{type:"text",className:"bcx-input",placeholder:e.placeholder,readOnly:!0})]},l))}),(0,s.jsx)("div",{style:{marginTop:16},children:(0,s.jsx)("span",{className:"bcx-btn",children:d})})]})]})},save:()=>null})})();}
if((!E||E["gallery"]!==false)){(()=>{"use strict";const l=window.wp.blocks,e=window.wp.i18n,a=window.wp.blockEditor,o=window.wp.components,n=window.ReactJSXRuntime,s=JSON.parse('{"UU":"shadcn-blocks/gallery"}');(0,l.registerBlockType)(s.UU,{edit:function({attributes:l,setAttributes:s}){const{images:t,layout:c,columns:i,aspectRatio:r,enableLightbox:d}=l,g="bcx-gallery"+("grid"!==c?` bcx-gallery--${c}`:""),u=(0,a.useBlockProps)({className:g,style:{"--bcx-gal-cols":i}});return(0,n.jsxs)(n.Fragment,{children:[(0,n.jsxs)(a.InspectorControls,{children:[(0,n.jsxs)(o.PanelBody,{title:(0,e.__)("Gallery Settings","shadcn-blocks"),children:[(0,n.jsx)(o.SelectControl,{label:(0,e.__)("Layout","shadcn-blocks"),value:c,options:[{label:"Grid",value:"grid"},{label:"Masonry",value:"masonry"},{label:"Collage",value:"collage"},{label:"Offset",value:"offset"},{label:"Stacked",value:"stacked"},{label:"Carousel Scroller",value:"carousel"}],onChange:l=>s({layout:l})}),(0,n.jsx)(o.RangeControl,{label:(0,e.__)("Columns","shadcn-blocks"),value:i,min:1,max:5,onChange:l=>s({columns:l})}),("grid"===c||"carousel"===c)&&(0,n.jsx)(o.SelectControl,{label:(0,e.__)("Aspect Ratio","shadcn-blocks"),value:r,options:[{label:"1:1",value:"1/1"},{label:"4:3",value:"4/3"},{label:"16:9",value:"16/9"},{label:"Auto",value:"auto"}],onChange:l=>s({aspectRatio:l})}),(0,n.jsx)(o.ToggleControl,{label:(0,e.__)("Enable Native Lightbox","shadcn-blocks"),checked:d,onChange:l=>s({enableLightbox:l})}),(0,n.jsx)(a.MediaUploadCheck,{children:(0,n.jsx)(a.MediaUpload,{multiple:!0,gallery:!0,value:t.map(l=>l.id).filter(Boolean),onSelect:l=>s({images:l.map((l,e)=>({id:l.id,url:l.url,alt:l.alt||"",caption:l.caption||"",linkUrl:t[e]&&t[e].linkUrl||""}))}),allowedTypes:["image"],render:({open:l})=>(0,n.jsx)(o.Button,{variant:"primary",onClick:l,children:t.length?(0,e.__)("Edit Gallery Images","shadcn-blocks"):(0,e.__)("Select Gallery Images","shadcn-blocks")})})})]}),t.length>0&&(0,n.jsx)(o.PanelBody,{title:(0,e.__)("Per-Image Links (optional)","shadcn-blocks"),initialOpen:!1,children:t.map((l,a)=>(0,n.jsx)(o.TextControl,{label:(0,e.__)(`Image #${a+1} Destination URL`,"shadcn-blocks"),value:l.linkUrl||"",onChange:l=>s({images:t.map((e,o)=>o===a?{...e,linkUrl:l}:e)})},a))})]}),(0,n.jsx)("div",{...u,children:0===t.length?(0,n.jsx)("div",{className:"bcx-card bcx-card__inner",style:{gridColumn:"1 / -1",textAlign:"center",color:"var(--muted-foreground)"},children:(0,e.__)("Select images in the inspector to populate the Shadcn gallery.","shadcn-blocks")}):t.map((l,e)=>(0,n.jsxs)("figure",{className:"bcx-gallery__item",style:"grid"===c||"carousel"===c?{aspectRatio:r}:void 0,children:[(0,n.jsx)("img",{src:l.url,alt:l.alt}),l.caption&&(0,n.jsx)("figcaption",{className:"bcx-gallery__cap",children:l.caption})]},e))})]})},save:()=>null})})();}
if((!E||E["heading"]!==false)){(()=>{"use strict";const e=window.wp.blocks,l=window.wp.i18n,a=window.wp.blockEditor,n=window.wp.components,o=window.ReactJSXRuntime,t=JSON.parse('{"UU":"shadcn-blocks/heading"}');(0,e.registerBlockType)(t.UU,{edit:function({attributes:e,setAttributes:t}){const{tag:s,text:c,eyebrow:i,size:d,align:r,gradient:b,typedWords:h,dynamicSource:g,dynamicKey:u}=e,x=(0,a.useBlockProps)({className:"bcx-heading-wrap",style:{textAlign:r,alignItems:"center"===r?"center":"end"===r?"flex-end":"flex-start"}}),p=s||"h2";return(0,o.jsxs)(o.Fragment,{children:[(0,o.jsxs)(a.InspectorControls,{children:[(0,o.jsxs)(n.PanelBody,{title:(0,l.__)("Heading Settings","shadcn-blocks"),children:[(0,o.jsx)(n.SelectControl,{label:(0,l.__)("HTML Tag","shadcn-blocks"),value:s,options:["h1","h2","h3","h4","h5","h6","p","div"].map(e=>({label:e.toUpperCase(),value:e})),onChange:e=>t({tag:e})}),(0,o.jsx)(n.SelectControl,{label:(0,l.__)("Fluid Size","shadcn-blocks"),value:d,options:[{label:"Small",value:"sm"},{label:"Medium",value:"md"},{label:"Large",value:"lg"},{label:"Extra Large",value:"xl"}],onChange:e=>t({size:e})}),(0,o.jsx)(n.SelectControl,{label:(0,l.__)("Alignment","shadcn-blocks"),value:r,options:[{label:"Start",value:"start"},{label:"Center",value:"center"},{label:"End",value:"end"}],onChange:e=>t({align:e})}),(0,o.jsx)(n.TextControl,{label:(0,l.__)("Eyebrow / Kicker Badge","shadcn-blocks"),value:i,onChange:e=>t({eyebrow:e})}),(0,o.jsx)(n.ToggleControl,{label:(0,l.__)("Subtle Gradient Text","shadcn-blocks"),checked:b,onChange:e=>t({gradient:e})}),(0,o.jsx)(n.TextControl,{label:(0,l.__)("Typed Words (comma-separated, optional)","shadcn-blocks"),value:h,onChange:e=>t({typedWords:e})})]}),(0,o.jsxs)(n.PanelBody,{title:(0,l.__)("Dynamic Field Binding","shadcn-blocks"),initialOpen:!1,children:[(0,o.jsx)(n.SelectControl,{label:(0,l.__)("Source","shadcn-blocks"),value:g,options:[{label:"None (Static)",value:"none"},{label:"WP Core",value:"wp"},{label:"Post Meta",value:"post_meta"},{label:"ACF",value:"acf"},{label:"Meta Box",value:"metabox"},{label:"Pods",value:"pods"}],onChange:e=>t({dynamicSource:e})}),"none"!==g&&(0,o.jsx)(n.TextControl,{label:(0,l.__)("Field Key","shadcn-blocks"),value:u,onChange:e=>t({dynamicKey:e})})]})]}),(0,o.jsxs)("div",{...x,children:[i&&(0,o.jsx)("span",{className:"bcx-eyebrow",children:i}),(0,o.jsx)(a.RichText,{tagName:p,className:`bcx-heading bcx-heading--${d}${b?" bcx-heading--gradient":""}`,value:c,onChange:e=>t({text:e}),placeholder:(0,l.__)("Write heading...","shadcn-blocks")})]})]})},save:()=>null})})();}
if((!E||E["horizontal-scroller"]!==false)){(()=>{"use strict";const e=window.wp.blocks,s=window.wp.blockEditor,o=window.wp.i18n,l=window.wp.components,c=window.ReactJSXRuntime,n=JSON.parse('{"UU":"shadcn-blocks/horizontal-scroller"}');(0,e.registerBlockType)(n.UU,{edit:function({attributes:e,setAttributes:n}){const{itemWidth:r,gap:t,hideScrollbar:a,showArrows:i}=e,b=(0,s.useBlockProps)({className:"bcx-scroller-wrap"}),d=(0,s.useInnerBlocksProps)({className:"bcx-scroller"+(a?" bcx-scroller--hide-bar":""),style:{"--bcx-scroller-item-w":r,"--bcx-gap":t}},{orientation:"horizontal",template:[["core/group"],["core/group"],["core/group"]]});return(0,c.jsxs)(c.Fragment,{children:[(0,c.jsx)(s.InspectorControls,{children:(0,c.jsxs)(l.PanelBody,{title:(0,o.__)("Scroller Settings","shadcn-blocks"),children:[(0,c.jsx)(l.TextControl,{label:(0,o.__)("Item Width (CSS)","shadcn-blocks"),value:r,onChange:e=>n({itemWidth:e})}),(0,c.jsx)(l.TextControl,{label:(0,o.__)("Gap (CSS)","shadcn-blocks"),value:t,onChange:e=>n({gap:e})}),(0,c.jsx)(l.ToggleControl,{label:(0,o.__)("Hide Scrollbar","shadcn-blocks"),checked:a,onChange:e=>n({hideScrollbar:e})}),(0,c.jsx)(l.ToggleControl,{label:(0,o.__)("Show Prev/Next Buttons","shadcn-blocks"),checked:i,onChange:e=>n({showArrows:e})})]})}),(0,c.jsxs)("div",{...b,children:[i&&(0,c.jsxs)("div",{className:"bcx-scroller__nav",children:[(0,c.jsx)("span",{className:"bcx-btn bcx-btn--outline bcx-btn--sm",children:"←"}),(0,c.jsx)("span",{className:"bcx-btn bcx-btn--outline bcx-btn--sm",children:"→"})]}),(0,c.jsx)("div",{...d})]})]})},save:()=>(0,c.jsx)(s.InnerBlocks.Content,{})})})();}
if((!E||E["hotspot"]!==false)){(function(wp){var el=wp.element.createElement,IC=wp.blockEditor.InspectorControls,ubp=wp.blockEditor.useBlockProps,PB=wp.components.PanelBody,TC=wp.components.TextControl;wp.blocks.registerBlockType('shadcn-blocks/hotspot',{edit:function(p){var a=p.attributes,bp=ubp({className:'bcx-card bcx-card__inner'});return el(wp.element.Fragment,null,el(IC,null,el(PB,{title:'Hotspot Image',initialOpen:true},el(TC,{label:'Image URL',value:a.imageUrl,onChange:function(v){p.setAttributes({imageUrl:v});}}),el(TC,{label:'Image Alt',value:a.imageAlt,onChange:function(v){p.setAttributes({imageAlt:v});}}))),el('div',bp,el('strong',null,'Image Hotspots ('+(a.pins||[]).length+' pins)'),a.imageUrl&&el('img',{src:a.imageUrl,alt:a.imageAlt||'',style:{maxWidth:'100%',marginTop:'0.5rem',borderRadius:'0.375rem'}})));},save:function(){return null;}});})(window.wp);}
if((!E||E["hover-card"]!==false)){(()=>{"use strict";const e=window.wp.blocks,a=window.wp.i18n,l=window.wp.blockEditor,n=window.wp.components,t=window.ReactJSXRuntime,o=JSON.parse('{"UU":"shadcn-blocks/hover-card"}');(0,e.registerBlockType)(o.UU,{edit:function({attributes:e,setAttributes:o}){const{triggerLabel:r,triggerUrl:s,title:c,badge:i,description:d,footerMeta:b,avatarUrl:g,align:x}=e,h=(0,l.useBlockProps)({className:"bcx-hover-card-wrap"});return(0,t.jsxs)(t.Fragment,{children:[(0,t.jsx)(l.InspectorControls,{children:(0,t.jsxs)(n.PanelBody,{title:(0,a.__)("Hover Card Settings","shadcn-blocks"),children:[(0,t.jsx)(n.TextControl,{label:(0,a.__)("Trigger Label","shadcn-blocks"),value:r,onChange:e=>o({triggerLabel:e})}),(0,t.jsx)(n.TextControl,{label:(0,a.__)("Trigger URL","shadcn-blocks"),value:s,onChange:e=>o({triggerUrl:e})}),(0,t.jsx)(n.TextControl,{label:(0,a.__)("Card Title","shadcn-blocks"),value:c,onChange:e=>o({title:e})}),(0,t.jsx)(n.TextControl,{label:(0,a.__)("Badge","shadcn-blocks"),value:i,onChange:e=>o({badge:e})}),(0,t.jsx)(n.TextareaControl,{label:(0,a.__)("Description","shadcn-blocks"),value:d,onChange:e=>o({description:e})}),(0,t.jsx)(n.TextControl,{label:(0,a.__)("Footer Meta","shadcn-blocks"),value:b,onChange:e=>o({footerMeta:e})}),(0,t.jsx)(n.TextControl,{label:(0,a.__)("Avatar URL (optional)","shadcn-blocks"),value:g,onChange:e=>o({avatarUrl:e})}),(0,t.jsx)(n.SelectControl,{label:(0,a.__)("Alignment","shadcn-blocks"),value:x,options:[{label:"Start",value:"start"},{label:"End",value:"end"}],onChange:e=>o({align:e})})]})}),(0,t.jsxs)("div",{...h,children:[(0,t.jsx)("span",{className:"bcx-btn bcx-btn--outline bcx-btn--sm",children:r}),(0,t.jsxs)("div",{className:"bcx-card bcx-card__inner",style:{marginTop:8,maxWidth:320,gap:"0.4rem"},children:[(0,t.jsx)("strong",{children:c}),(0,t.jsx)("p",{style:{margin:0,fontSize:"0.8125rem",color:"var(--muted-foreground)"},children:d})]})]})]})},save:()=>null})})();}
if((!E||E["icon-list"]!==false)){(()=>{"use strict";const e=window.wp.blocks,s=window.wp.i18n,t=window.wp.blockEditor,l=window.wp.components,n=window.ReactJSXRuntime,o=JSON.parse('{"UU":"shadcn-blocks/icon-list"}');(0,e.registerBlockType)(o.UU,{edit:function({attributes:e,setAttributes:o}){const{items:c,columns:i,iconColor:a}=e,r=(0,t.useBlockProps)({className:"bcx-icon-list",style:{"--bcx-list-cols":i}}),d=(e,s,t)=>{o({items:c.map((l,n)=>n===e?{...l,[s]:t}:l)})};return(0,n.jsxs)(n.Fragment,{children:[(0,n.jsxs)(t.InspectorControls,{children:[(0,n.jsxs)(l.PanelBody,{title:(0,s.__)("Icon List Settings","shadcn-blocks"),children:[(0,n.jsx)(l.RangeControl,{label:(0,s.__)("Columns","shadcn-blocks"),value:i,min:1,max:3,onChange:e=>o({columns:e})}),(0,n.jsx)(l.SelectControl,{label:(0,s.__)("Icon Color Token","shadcn-blocks"),value:a,options:[{label:"Primary",value:"primary"},{label:"Success",value:"success"},{label:"Muted",value:"muted"},{label:"Destructive",value:"destructive"}],onChange:e=>o({iconColor:e})})]}),(0,n.jsxs)(l.PanelBody,{title:(0,s.__)("List Items","shadcn-blocks"),children:[c.map((e,t)=>(0,n.jsxs)("div",{style:{borderBottom:"1px solid #ddd",paddingBottom:10,marginBottom:10},children:[(0,n.jsx)(l.TextControl,{label:(0,s.__)("Icon Slug (Lucide)","shadcn-blocks"),value:e.icon,onChange:e=>d(t,"icon",e)}),(0,n.jsx)(l.TextControl,{label:(0,s.__)("Text","shadcn-blocks"),value:e.text,onChange:e=>d(t,"text",e)}),(0,n.jsx)(l.TextControl,{label:(0,s.__)("Subtext (optional)","shadcn-blocks"),value:e.subtext||"",onChange:e=>d(t,"subtext",e)}),(0,n.jsx)(l.Button,{isDestructive:!0,variant:"link",onClick:()=>o({items:c.filter((e,s)=>s!==t)}),children:(0,s.__)("Remove","shadcn-blocks")})]},t)),(0,n.jsx)(l.Button,{variant:"secondary",onClick:()=>o({items:[...c,{icon:"check-circle",text:"New feature item",subtext:""}]}),children:(0,s.__)("Add Item","shadcn-blocks")})]})]}),(0,n.jsx)("ul",{...r,children:c.map((e,s)=>(0,n.jsxs)("li",{className:"bcx-icon-list__item",children:[(0,n.jsx)("span",{className:`bcx-icon-list__icon bcx-icon-list__icon--${a}`,"aria-hidden":"true",children:"✓"}),(0,n.jsxs)("div",{children:[(0,n.jsx)("div",{children:e.text}),e.subtext&&(0,n.jsx)("div",{style:{fontSize:"0.8125rem",color:"var(--muted-foreground)"},children:e.subtext})]})]},s))})]})},save:()=>null})})();}
if((!E||E["icon"]!==false)){(()=>{"use strict";const e=window.wp.blocks,l=window.wp.i18n,o=window.wp.blockEditor,n=window.wp.components,a=window.ReactJSXRuntime,c=JSON.parse('{"UU":"shadcn-blocks/icon"}');(0,e.registerBlockType)(c.UU,{edit:function({attributes:e,setAttributes:c}){const{icon:s,customSvg:i,shape:r,size:t,title:d,description:b,linkUrl:h,cardMode:u,animation:p}=e,x=window.shadcnBlocksConfig&&window.shadcnBlocksConfig.icons||["sparkles","zap","shield","layers","code","rocket"],g=(0,o.useBlockProps)({className:"bcx-icon-box"+(u?" bcx-card bcx-card--hover bcx-card__inner":"")}),v=["bcx-icon-badge","circle"===r?"bcx-icon-badge--circle":"","primary"===r?"bcx-icon-badge--primary":"",p&&"none"!==p?`bcx-svg-anim--${p}`:""].filter(Boolean).join(" ");return(0,a.jsxs)(a.Fragment,{children:[(0,a.jsx)(o.InspectorControls,{children:(0,a.jsxs)(n.PanelBody,{title:(0,l.__)("Icon & Box Settings","shadcn-blocks"),children:[(0,a.jsx)(n.SelectControl,{label:(0,l.__)("Lucide Icon","shadcn-blocks"),value:s,options:x.map(e=>({label:e,value:e})),onChange:e=>c({icon:e})}),(0,a.jsx)(n.SelectControl,{label:(0,l.__)("Badge Style","shadcn-blocks"),value:r,options:[{label:"Rounded Secondary",value:"rounded"},{label:"Circle Secondary",value:"circle"},{label:"Primary Filled",value:"primary"}],onChange:e=>c({shape:e})}),(0,a.jsx)(n.SelectControl,{label:(0,l.__)("SVG Animation","shadcn-blocks"),value:p,options:[{label:"None",value:"none"},{label:"Stroke Draw",value:"draw"},{label:"Pulse",value:"pulse"},{label:"Float",value:"float"},{label:"Spin Slow",value:"spin-slow"},{label:"Scale Hover",value:"scale-hover"}],onChange:e=>c({animation:e})}),(0,a.jsx)(n.RangeControl,{label:(0,l.__)("Icon Size (px)","shadcn-blocks"),value:t,min:14,max:48,onChange:e=>c({size:e})}),(0,a.jsx)(n.ToggleControl,{label:(0,l.__)("Render as Info Box Card","shadcn-blocks"),checked:u,onChange:e=>c({cardMode:e})}),(0,a.jsx)(n.TextControl,{label:(0,l.__)("Link URL (optional)","shadcn-blocks"),value:h,onChange:e=>c({linkUrl:e})}),(0,a.jsx)(n.TextareaControl,{label:(0,l.__)("Custom Sanitized SVG (optional)","shadcn-blocks"),value:i,onChange:e=>c({customSvg:e})})]})}),(0,a.jsxs)("div",{...g,children:[(0,a.jsx)("span",{className:v,"aria-hidden":"true",children:"✦"}),(0,a.jsx)(o.RichText,{tagName:"h3",style:{margin:0,fontSize:"1.05rem",fontWeight:600},value:d,onChange:e=>c({title:e}),placeholder:(0,l.__)("Title...","shadcn-blocks")}),(0,a.jsx)(o.RichText,{tagName:"p",style:{margin:0,fontSize:"0.875rem",color:"var(--muted-foreground)"},value:b,onChange:e=>c({description:e}),placeholder:(0,l.__)("Description...","shadcn-blocks")})]})]})},save:()=>null})})();}
if((!E||E["image-overlay"]!==false)){(()=>{"use strict";const e=window.wp.blocks,l=window.wp.i18n,a=window.wp.blockEditor,s=window.wp.components,t=window.ReactJSXRuntime,n=JSON.parse('{"UU":"shadcn-blocks/image-overlay"}');(0,e.registerBlockType)(n.UU,{edit:function({attributes:e,setAttributes:n}){const{imageUrl:o,eyebrow:i,title:c,subtitle:r,linkUrl:d,variant:b,aspectRatio:g}=e,v=(0,a.useBlockProps)({className:`bcx-img-overlay bcx-img-overlay--${b}`,style:{aspectRatio:g}});return(0,t.jsxs)(t.Fragment,{children:[(0,t.jsx)(a.InspectorControls,{children:(0,t.jsxs)(s.PanelBody,{title:(0,l.__)("Image Overlay Settings","shadcn-blocks"),children:[(0,t.jsx)(s.SelectControl,{label:(0,l.__)("Overlay Style","shadcn-blocks"),value:b,options:[{label:"Always Visible Gradient",value:"gradient"},{label:"Reveal Content on Hover",value:"hover-reveal"}],onChange:e=>n({variant:e})}),(0,t.jsx)(s.SelectControl,{label:(0,l.__)("Aspect Ratio","shadcn-blocks"),value:g,options:[{label:"1:1",value:"1/1"},{label:"4:3",value:"4/3"},{label:"16:9",value:"16/9"},{label:"3:4",value:"3/4"}],onChange:e=>n({aspectRatio:e})}),(0,t.jsx)(s.TextControl,{label:(0,l.__)("Eyebrow Badge","shadcn-blocks"),value:i,onChange:e=>n({eyebrow:e})}),(0,t.jsx)(s.TextControl,{label:(0,l.__)("Destination URL","shadcn-blocks"),value:d,onChange:e=>n({linkUrl:e})}),(0,t.jsx)(a.MediaUploadCheck,{children:(0,t.jsx)(a.MediaUpload,{onSelect:e=>n({imageUrl:e.url||""}),allowedTypes:["image"],render:({open:e})=>(0,t.jsx)(s.Button,{variant:"secondary",onClick:e,children:o?(0,l.__)("Change Image","shadcn-blocks"):(0,l.__)("Select Image","shadcn-blocks")})})})]})}),(0,t.jsxs)("article",{...v,children:[o&&(0,t.jsx)("img",{src:o,alt:c,className:"bcx-img-overlay__bg"}),(0,t.jsx)("div",{className:"bcx-img-overlay__scrim"}),(0,t.jsxs)("div",{className:"bcx-img-overlay__content",children:[i&&(0,t.jsx)("span",{className:"bcx-badge",style:{alignSelf:"flex-start"},children:i}),(0,t.jsx)(a.RichText,{tagName:"h3",style:{margin:0,fontSize:"1.125rem"},value:c,onChange:e=>n({title:e})}),(0,t.jsx)(a.RichText,{tagName:"p",style:{margin:0,fontSize:"0.875rem",opacity:.85},value:r,onChange:e=>n({subtitle:e})})]})]})]})},save:()=>null})})();}
if((!E||E["kbd"]!==false)){(function (wp) {
  var el = wp.element.createElement;
  var InspectorControls = wp.blockEditor.InspectorControls;
  var useBlockProps = wp.blockEditor.useBlockProps;
  var PanelBody = wp.components.PanelBody;
  var TextControl = wp.components.TextControl;

  wp.blocks.registerBlockType('shadcn-blocks/kbd', {
    edit: function (props) {
      var a = props.attributes;
      var parts = (a.keys || '').split('+').map(function (s) { return s.trim(); }).filter(Boolean);
      var blockProps = useBlockProps({ className: 'bcx-kbd-group' });
      return el(wp.element.Fragment, null,
        el(InspectorControls, null,
          el(PanelBody, { title: 'Shortcut Settings', initialOpen: true },
            el(TextControl, { label: 'Keys (use + to separate)', value: a.keys, onChange: function (v) { props.setAttributes({ keys: v }); } }),
            el(TextControl, { label: 'Description Label', value: a.label, onChange: function (v) { props.setAttributes({ label: v }); } })
          )
        ),
        el('span', blockProps,
          parts.map(function (k, i) { return el('kbd', { key: i, className: 'bcx-kbd' }, k); }),
          a.label ? el('span', { className: 'bcx-kbd-label' }, a.label) : null
        )
      );
    },
    save: function () { return null; }
  });
})(window.wp);}
if((!E||E["login-form"]!==false)){(()=>{"use strict";const s=window.wp.blocks,e=window.wp.i18n,l=window.wp.blockEditor,n=window.wp.components,t=window.ReactJSXRuntime,a=JSON.parse('{"UU":"shadcn-blocks/login-form"}');(0,s.registerBlockType)(a.UU,{edit:function({attributes:s,setAttributes:a}){const{title:o,subtitle:c,submitLabel:r,redirectUrl:i,showLostPassword:d}=s,b=(0,l.useBlockProps)({className:"bcx-card bcx-card__inner",style:{maxWidth:420}});return(0,t.jsxs)(t.Fragment,{children:[(0,t.jsx)(l.InspectorControls,{children:(0,t.jsxs)(n.PanelBody,{title:(0,e.__)("Login Card Settings","shadcn-blocks"),children:[(0,t.jsx)(n.TextControl,{label:(0,e.__)("Title","shadcn-blocks"),value:o,onChange:s=>a({title:s})}),(0,t.jsx)(n.TextControl,{label:(0,e.__)("Subtitle","shadcn-blocks"),value:c,onChange:s=>a({subtitle:s})}),(0,t.jsx)(n.TextControl,{label:(0,e.__)("Submit Label","shadcn-blocks"),value:r,onChange:s=>a({submitLabel:s})}),(0,t.jsx)(n.TextControl,{label:(0,e.__)("Redirect After Login URL","shadcn-blocks"),value:i,onChange:s=>a({redirectUrl:s})}),(0,t.jsx)(n.ToggleControl,{label:(0,e.__)("Show Lost Password Link","shadcn-blocks"),checked:d,onChange:s=>a({showLostPassword:s})})]})}),(0,t.jsxs)("div",{...b,children:[(0,t.jsx)("h3",{style:{margin:"0 0 0.25rem"},children:o}),(0,t.jsx)("p",{style:{margin:"0 0 1rem",fontSize:"0.875rem",color:"var(--muted-foreground)"},children:c}),(0,t.jsxs)("div",{style:{display:"grid",gap:12},children:[(0,t.jsxs)("div",{children:[(0,t.jsx)("span",{className:"bcx-label",children:(0,e.__)("Username or Email","shadcn-blocks")}),(0,t.jsx)("input",{className:"bcx-input",readOnly:!0})]}),(0,t.jsxs)("div",{children:[(0,t.jsx)("span",{className:"bcx-label",children:(0,e.__)("Password","shadcn-blocks")}),(0,t.jsx)("input",{type:"password",className:"bcx-input",readOnly:!0})]}),(0,t.jsx)("span",{className:"bcx-btn",style:{width:"100%"},children:r})]})]})]})},save:()=>null})})();}
if((!E||E["logo-cloud"]!==false)){(()=>{"use strict";const e=window.wp.blocks,o=window.wp.i18n,l=window.wp.blockEditor,n=window.wp.components,s=window.ReactJSXRuntime,t=JSON.parse('{"UU":"shadcn-blocks/logo-cloud"}');(0,e.registerBlockType)(t.UU,{edit:function({attributes:e,setAttributes:t}){const{title:a,mode:i,logos:r}=e,d=(0,l.useBlockProps)();return(0,s.jsxs)(s.Fragment,{children:[(0,s.jsxs)(l.InspectorControls,{children:[(0,s.jsxs)(n.PanelBody,{title:(0,o.__)("Logo Cloud Settings","shadcn-blocks"),children:[(0,s.jsx)(n.TextControl,{label:(0,o.__)("Eyebrow / Title","shadcn-blocks"),value:a,onChange:e=>t({title:e})}),(0,s.jsx)(n.SelectControl,{label:(0,o.__)("Display Mode","shadcn-blocks"),value:i,options:[{label:"Responsive Grid",value:"grid"},{label:"Pure-CSS Infinite Marquee",value:"marquee"}],onChange:e=>t({mode:e})})]}),(0,s.jsxs)(n.PanelBody,{title:(0,o.__)("Logos","shadcn-blocks"),children:[r.map((e,l)=>(0,s.jsxs)("div",{style:{borderBottom:"1px solid #ddd",paddingBottom:8,marginBottom:8},children:[(0,s.jsx)(n.TextControl,{label:(0,o.__)("Brand Name","shadcn-blocks"),value:e.name,onChange:e=>t({logos:r.map((o,n)=>n===l?{...o,name:e}:o)})}),(0,s.jsx)(n.TextControl,{label:(0,o.__)("Image URL (optional)","shadcn-blocks"),value:e.url,onChange:e=>t({logos:r.map((o,n)=>n===l?{...o,url:e}:o)})}),(0,s.jsx)(n.Button,{isDestructive:!0,variant:"link",onClick:()=>t({logos:r.filter((e,o)=>o!==l)}),children:(0,o.__)("Remove","shadcn-blocks")})]},l)),(0,s.jsx)(n.Button,{variant:"secondary",onClick:()=>t({logos:[...r,{name:"Partner",url:""}]}),children:(0,o.__)("Add Logo","shadcn-blocks")})]})]}),(0,s.jsxs)("div",{...d,children:[a&&(0,s.jsx)("p",{style:{textAlign:"center",fontSize:"0.8125rem",color:"var(--muted-foreground)",marginBottom:16},children:a}),(0,s.jsx)("div",{className:"bcx-logos-grid",children:r.map((e,o)=>(0,s.jsx)("div",{className:"bcx-badge bcx-badge--outline",style:{padding:"0.5rem 1rem",fontSize:"0.875rem"},children:e.url?(0,s.jsx)("img",{src:e.url,alt:e.name,style:{maxHeight:28}}):e.name},o))})]})]})},save:()=>null})})();}
if((!E||E["map"]!==false)){(()=>{"use strict";const e=window.wp.blocks,a=window.wp.i18n,l=window.wp.blockEditor,o=window.wp.components,n=window.ReactJSXRuntime,s=JSON.parse('{"UU":"shadcn-blocks/map"}');(0,e.registerBlockType)(s.UU,{edit:function({attributes:e,setAttributes:s}){const{provider:c,query:t,lat:d,lng:r,zoom:i,height:h,facade:g}=e,b=(0,l.useBlockProps)({className:"bcx-map-wrap",style:{height:h}});return(0,n.jsxs)(n.Fragment,{children:[(0,n.jsx)(l.InspectorControls,{children:(0,n.jsxs)(o.PanelBody,{title:(0,a.__)("Map Settings","shadcn-blocks"),children:[(0,n.jsx)(o.SelectControl,{label:(0,a.__)("Map Provider","shadcn-blocks"),value:c,options:[{label:"OpenStreetMap (No API Key)",value:"osm"},{label:"Google Maps Embed",value:"google"}],onChange:e=>s({provider:e})}),"google"===c?(0,n.jsx)(o.TextControl,{label:(0,a.__)("Address / Place Query","shadcn-blocks"),value:t,onChange:e=>s({query:e})}):(0,n.jsxs)(n.Fragment,{children:[(0,n.jsx)(o.TextControl,{label:(0,a.__)("Latitude","shadcn-blocks"),value:d,onChange:e=>s({lat:e})}),(0,n.jsx)(o.TextControl,{label:(0,a.__)("Longitude","shadcn-blocks"),value:r,onChange:e=>s({lng:e})})]}),(0,n.jsx)(o.RangeControl,{label:(0,a.__)("Zoom","shadcn-blocks"),value:i,min:2,max:18,onChange:e=>s({zoom:e})}),(0,n.jsx)(o.RangeControl,{label:(0,a.__)("Height (px)","shadcn-blocks"),value:h,min:180,max:640,onChange:e=>s({height:e})}),(0,n.jsx)(o.ToggleControl,{label:(0,a.__)("Privacy Click-to-Load Facade (0 KB until click)","shadcn-blocks"),checked:g,onChange:e=>s({facade:e})})]})}),(0,n.jsx)("div",{...b,children:(0,n.jsxs)("div",{className:"bcx-map-facade",children:[(0,n.jsx)("strong",{children:"google"===c?t:`${d}, ${r}`}),(0,n.jsx)("span",{className:"bcx-badge",children:g?(0,a.__)("Click-to-Load Facade Enabled","shadcn-blocks"):(0,a.__)("Direct Iframe","shadcn-blocks")})]})})]})},save:()=>null})})();}
if((!E||E["menu-list"]!==false)){(()=>{"use strict";const e=window.wp.blocks,n=window.wp.i18n,s=window.wp.blockEditor,t=window.wp.components,i=window.ReactJSXRuntime,o=JSON.parse('{"UU":"shadcn-blocks/menu-list"}');(0,e.registerBlockType)(o.UU,{edit:function({attributes:e,setAttributes:o}){const{sectionTitle:l,columns:a,items:c}=e,r=(0,s.useBlockProps)(),d=(e,n,s)=>o({items:c.map((t,i)=>i===e?{...t,[n]:s}:t)});return(0,i.jsxs)(i.Fragment,{children:[(0,i.jsxs)(s.InspectorControls,{children:[(0,i.jsxs)(t.PanelBody,{title:(0,n.__)("Menu Settings","shadcn-blocks"),children:[(0,i.jsx)(t.TextControl,{label:(0,n.__)("Section Title","shadcn-blocks"),value:l,onChange:e=>o({sectionTitle:e})}),(0,i.jsx)(t.RangeControl,{label:(0,n.__)("Columns","shadcn-blocks"),value:a,min:1,max:2,onChange:e=>o({columns:e})})]}),(0,i.jsxs)(t.PanelBody,{title:(0,n.__)("Menu Items","shadcn-blocks"),children:[c.map((e,s)=>(0,i.jsxs)("div",{style:{borderBottom:"1px solid #ddd",paddingBottom:8,marginBottom:8},children:[(0,i.jsx)(t.TextControl,{label:(0,n.__)("Item Name","shadcn-blocks"),value:e.name,onChange:e=>d(s,"name",e)}),(0,i.jsx)(t.TextControl,{label:(0,n.__)("Price","shadcn-blocks"),value:e.price,onChange:e=>d(s,"price",e)}),(0,i.jsx)(t.TextControl,{label:(0,n.__)("Badge (optional)","shadcn-blocks"),value:e.badge||"",onChange:e=>d(s,"badge",e)}),(0,i.jsx)(t.TextareaControl,{label:(0,n.__)("Description","shadcn-blocks"),value:e.description||"",onChange:e=>d(s,"description",e)}),(0,i.jsx)(t.Button,{isDestructive:!0,variant:"link",onClick:()=>o({items:c.filter((e,n)=>n!==s)}),children:(0,n.__)("Remove","shadcn-blocks")})]},s)),(0,i.jsx)(t.Button,{variant:"secondary",onClick:()=>o({items:[...c,{name:"New Dish",price:"$10.00",description:"",badge:""}]}),children:(0,n.__)("Add Item","shadcn-blocks")})]})]}),(0,i.jsxs)("div",{...r,children:[l&&(0,i.jsx)("h3",{style:{marginTop:0},children:l}),(0,i.jsx)("div",{className:"bcx-row",style:{"--bcx-cols-desktop":`repeat(${a}, minmax(0, 1fr))`},children:c.map((e,n)=>(0,i.jsxs)("div",{className:"bcx-card bcx-card__inner",style:{gap:"0.35rem"},children:[(0,i.jsxs)("div",{style:{display:"flex",justifyContent:"space-between",alignItems:"baseline",gap:8},children:[(0,i.jsx)("strong",{children:e.name}),(0,i.jsx)("span",{style:{fontWeight:700,fontVariantNumeric:"tabular-nums"},children:e.price})]}),e.description&&(0,i.jsx)("p",{style:{margin:0,fontSize:"0.8125rem",color:"var(--muted-foreground)"},children:e.description})]},n))})]})]})},save:()=>null})})();}
if((!E||E["pagination"]!==false)){(()=>{"use strict";const n=window.wp.blocks,e=window.wp.i18n,l=window.wp.blockEditor,a=window.wp.components,s=window.ReactJSXRuntime,t=JSON.parse('{"UU":"shadcn-blocks/pagination"}');(0,n.registerBlockType)(t.UU,{edit:function({attributes:n,setAttributes:t}){const{align:c,prevLabel:b,nextLabel:i,midSize:o}=n,x=(0,l.useBlockProps)({style:{display:"flex",justifyContent:c,gap:6,flexWrap:"wrap"}});return(0,s.jsxs)(s.Fragment,{children:[(0,s.jsx)(l.InspectorControls,{children:(0,s.jsxs)(a.PanelBody,{title:(0,e.__)("Pagination Settings","shadcn-blocks"),children:[(0,s.jsx)(a.SelectControl,{label:(0,e.__)("Alignment","shadcn-blocks"),value:c,options:[{label:"Start",value:"flex-start"},{label:"Center",value:"center"},{label:"End",value:"flex-end"}],onChange:n=>t({align:n})}),(0,s.jsx)(a.TextControl,{label:(0,e.__)("Previous Label","shadcn-blocks"),value:b,onChange:n=>t({prevLabel:n})}),(0,s.jsx)(a.TextControl,{label:(0,e.__)("Next Label","shadcn-blocks"),value:i,onChange:n=>t({nextLabel:n})}),(0,s.jsx)(a.RangeControl,{label:(0,e.__)("Mid Size","shadcn-blocks"),value:o,min:1,max:5,onChange:n=>t({midSize:n})})]})}),(0,s.jsxs)("nav",{...x,"aria-label":"Pagination",children:[(0,s.jsx)("span",{className:"bcx-btn bcx-btn--outline bcx-btn--sm",children:b}),(0,s.jsx)("span",{className:"bcx-btn bcx-btn--sm",children:"1"}),(0,s.jsx)("span",{className:"bcx-btn bcx-btn--outline bcx-btn--sm",children:"2"}),(0,s.jsx)("span",{className:"bcx-btn bcx-btn--outline bcx-btn--sm",children:"3"}),(0,s.jsx)("span",{className:"bcx-btn bcx-btn--outline bcx-btn--sm",children:i})]})]})},save:()=>null})})();}
if((!E||E["popup"]!==false)){(()=>{"use strict";const e=window.wp.blocks,l=window.wp.blockEditor,n=window.wp.i18n,a=window.wp.components,o=window.ReactJSXRuntime,s=JSON.parse('{"UU":"shadcn-blocks/popup"}');(0,e.registerBlockType)(s.UU,{edit:function({attributes:e,setAttributes:s}){const{triggerType:t,buttonLabel:r,title:c,description:i,delayMs:d,scrollPct:u,frequencyHours:b,maxWidth:p}=e,h=(0,l.useBlockProps)({className:"bcx-card bcx-card__inner"}),g=(0,l.useInnerBlocksProps)({style:{marginTop:12}},{template:[["core/paragraph",{content:"Add any blocks inside this popup modal."}]]});return(0,o.jsxs)(o.Fragment,{children:[(0,o.jsx)(l.InspectorControls,{children:(0,o.jsxs)(a.PanelBody,{title:(0,n.__)("Popup Trigger & Rules","shadcn-blocks"),children:[(0,o.jsx)(a.SelectControl,{label:(0,n.__)("Trigger Type","shadcn-blocks"),value:t,options:[{label:"Button Click",value:"click"},{label:"Time Delay (Auto)",value:"delay"},{label:"Scroll Depth %",value:"scroll"},{label:"Exit Intent (Mouse Leave)",value:"exit"}],onChange:e=>s({triggerType:e})}),"click"===t&&(0,o.jsx)(a.TextControl,{label:(0,n.__)("Trigger Button Label","shadcn-blocks"),value:r,onChange:e=>s({buttonLabel:e})}),"delay"===t&&(0,o.jsx)(a.RangeControl,{label:(0,n.__)("Delay (ms)","shadcn-blocks"),value:d,min:500,max:15e3,step:500,onChange:e=>s({delayMs:e})}),"scroll"===t&&(0,o.jsx)(a.RangeControl,{label:(0,n.__)("Scroll Threshold (%)","shadcn-blocks"),value:u,min:10,max:95,onChange:e=>s({scrollPct:e})}),(0,o.jsx)(a.RangeControl,{label:(0,n.__)("Frequency Cap (Hours, 0 = always)","shadcn-blocks"),value:b,min:0,max:720,onChange:e=>s({frequencyHours:e})}),(0,o.jsx)(a.TextControl,{label:(0,n.__)("Modal Title","shadcn-blocks"),value:c,onChange:e=>s({title:e})}),(0,o.jsx)(a.TextControl,{label:(0,n.__)("Modal Description","shadcn-blocks"),value:i,onChange:e=>s({description:e})}),(0,o.jsx)(a.SelectControl,{label:(0,n.__)("Modal Width","shadcn-blocks"),value:p,options:[{label:"Small (24rem)",value:"24rem"},{label:"Medium (32rem)",value:"32rem"},{label:"Large (48rem)",value:"48rem"}],onChange:e=>s({maxWidth:e})})]})}),(0,o.jsxs)("div",{...h,children:[(0,o.jsxs)("div",{style:{display:"flex",justifyContent:"space-between",alignItems:"center"},children:[(0,o.jsx)("strong",{children:c}),(0,o.jsx)("span",{className:"bcx-badge",children:`Trigger: ${t}`})]}),i&&(0,o.jsx)("p",{style:{margin:"0.25rem 0 0",fontSize:"0.8125rem",color:"var(--muted-foreground)"},children:i}),(0,o.jsx)("div",{...g})]})]})},save:()=>(0,o.jsx)(l.InnerBlocks.Content,{})})})();}
if((!E||E["pricing-table"]!==false)){(function (wp) {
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
})(window.wp);}
if((!E||E["progress-bar"]!==false)){(function(wp){var el=wp.element.createElement,IC=wp.blockEditor.InspectorControls,ubp=wp.blockEditor.useBlockProps,PB=wp.components.PanelBody,SC=wp.components.SelectControl,TG=wp.components.ToggleControl;wp.blocks.registerBlockType('shadcn-blocks/progress-bar',{edit:function(p){var a=p.attributes,bp=ubp({className:'bcx-pbar-list'});return el(wp.element.Fragment,null,el(IC,null,el(PB,{title:'Progress Bar Settings',initialOpen:true},el(SC,{label:'Color Variant',value:a.variant,options:[{label:'Primary',value:'primary'},{label:'Destructive',value:'destructive'},{label:'Muted',value:'muted'}],onChange:function(v){p.setAttributes({variant:v});}}),el(TG,{label:'Show Percentage',checked:!!a.showPercent,onChange:function(v){p.setAttributes({showPercent:v});}}))),el('div',bp,(a.items||[]).map(function(it,i){return el('div',{key:i,className:'bcx-pbar'},el('div',{className:'bcx-pbar__head'},el('span',null,it.label),a.showPercent&&el('span',null,(it.value||0)+'%')),el('div',{className:'bcx-pbar__track'},el('div',{className:'bcx-pbar__fill',style:{inlineSize:(it.value||0)+'%'}})));})));},save:function(){return null;}});})(window.wp);}
if((!E||E["query-grid"]!==false)){(()=>{"use strict";const e=window.wp.blocks,o=window.wp.i18n,s=window.wp.blockEditor,l=window.wp.components,n=window.ReactJSXRuntime,a=JSON.parse('{"UU":"shadcn-blocks/query-grid"}');(0,e.registerBlockType)(a.UU,{edit:function({attributes:e,setAttributes:a}){const{postType:c,taxonomy:t,postsPerPage:r,columns:h,layout:d,showFilters:b,showSearch:i,showSort:x,showCount:g,showLoadMore:u,showExcerpt:w,showMeta:_,noResultsText:p}=e,m=(0,s.useBlockProps)({className:"bcx-query-wrap"});return(0,n.jsxs)(n.Fragment,{children:[(0,n.jsx)(s.InspectorControls,{children:(0,n.jsxs)(l.PanelBody,{title:(0,o.__)("Query Grid Settings","shadcn-blocks"),children:[(0,n.jsx)(l.TextControl,{label:(0,o.__)("Post Type Slug","shadcn-blocks"),value:c,onChange:e=>a({postType:e})}),(0,n.jsx)(l.TextControl,{label:(0,o.__)("Filter Taxonomy Slug","shadcn-blocks"),value:t,onChange:e=>a({taxonomy:e})}),(0,n.jsx)(l.ToggleControl,{label:(0,o.__)("Show Second Taxonomy Filter","shadcn-blocks"),checked:!!e.showTax2,onChange:v=>a({showTax2:v})}),e.showTax2?(0,n.jsx)(l.TextControl,{label:(0,o.__)("Second Taxonomy Slug","shadcn-blocks"),value:e.taxonomy2||"",onChange:v=>a({taxonomy2:v})}):null,(0,n.jsx)(l.SelectControl,{label:(0,o.__)("Layout","shadcn-blocks"),value:d,options:[{label:"Grid",value:"grid"},{label:"List",value:"list"},{label:"Masonry",value:"masonry"}],onChange:e=>a({layout:e})}),(0,n.jsx)(l.RangeControl,{label:(0,o.__)("Posts Per Page","shadcn-blocks"),value:r,min:1,max:24,onChange:e=>a({postsPerPage:e})}),(0,n.jsx)(l.RangeControl,{label:(0,o.__)("Desktop Columns","shadcn-blocks"),value:h,min:1,max:4,onChange:e=>a({columns:e})}),(0,n.jsx)(l.ToggleControl,{label:(0,o.__)("Show Live Taxonomy Filters","shadcn-blocks"),checked:b,onChange:e=>a({showFilters:e})}),(0,n.jsx)(l.ToggleControl,{label:(0,o.__)("Show Live Search Input","shadcn-blocks"),checked:i,onChange:e=>a({showSearch:e})}),(0,n.jsx)(l.ToggleControl,{label:(0,o.__)("Show Sort Dropdown","shadcn-blocks"),checked:x,onChange:e=>a({showSort:e})}),(0,n.jsx)(l.ToggleControl,{label:(0,o.__)("Show Result Count","shadcn-blocks"),checked:g,onChange:e=>a({showCount:e})}),(0,n.jsx)(l.ToggleControl,{label:(0,o.__)("Show Load More Button","shadcn-blocks"),checked:u,onChange:e=>a({showLoadMore:e})}),(0,n.jsx)(l.ToggleControl,{label:(0,o.__)("Show Price Range Filter","shadcn-blocks"),checked:!!e.showPriceRange,onChange:t=>a({showPriceRange:t})}),(0,n.jsx)(l.ToggleControl,{label:(0,o.__)("Show Excerpt","shadcn-blocks"),checked:w,onChange:e=>a({showExcerpt:e})}),(0,n.jsx)(l.ToggleControl,{label:(0,o.__)("Show Date & Reading Time","shadcn-blocks"),checked:_,onChange:e=>a({showMeta:e})}),(0,n.jsx)(l.TextControl,{label:(0,o.__)("No Results Text","shadcn-blocks"),value:p,onChange:e=>a({noResultsText:e})})]})}),(0,n.jsxs)("div",{...m,children:[b&&(0,n.jsxs)("div",{className:"bcx-filter-pills",children:[(0,n.jsx)("span",{className:"bcx-btn bcx-btn--sm",children:(0,o.__)("All","shadcn-blocks")}),(0,n.jsx)("span",{className:"bcx-btn bcx-btn--outline bcx-btn--sm",children:(0,o.__)("Category 1","shadcn-blocks")}),(0,n.jsx)("span",{className:"bcx-btn bcx-btn--outline bcx-btn--sm",children:(0,o.__)("Category 2","shadcn-blocks")})]}),(0,n.jsx)("div",{className:"bcx-query-grid",style:{"--bcx-q-cols-desktop":h},children:[1,2,3].slice(0,h).map(e=>(0,n.jsxs)("article",{className:"bcx-card bcx-card--hover bcx-card__inner",style:{gap:"0.5rem"},children:[(0,n.jsx)("span",{className:"bcx-badge bcx-badge--secondary",style:{alignSelf:"flex-start"},children:c}),(0,n.jsx)("h3",{style:{margin:0,fontSize:"1.05rem"},children:`Sample ${c} #${e}`}),w&&(0,n.jsx)("p",{style:{margin:0,fontSize:"0.8125rem",color:"var(--muted-foreground)"},children:(0,o.__)("Server-rendered post preview card.","shadcn-blocks")})]},e))})]})]})},save:()=>null})})();}
if((!E||E["reading-progress"]!==false)){(function (wp) {
  var el = wp.element.createElement;
  var InspectorControls = wp.blockEditor.InspectorControls;
  var useBlockProps = wp.blockEditor.useBlockProps;
  var PanelBody = wp.components.PanelBody;
  var RangeControl = wp.components.RangeControl;
  var SelectControl = wp.components.SelectControl;

  wp.blocks.registerBlockType('shadcn-blocks/reading-progress', {
    edit: function (props) {
      var a = props.attributes;
      var blockProps = useBlockProps({ className: 'bcx-reading-progress-editor' });
      return el(wp.element.Fragment, null,
        el(InspectorControls, null,
          el(PanelBody, { title: 'Reading Progress Settings', initialOpen: true },
            el(RangeControl, { label: 'Bar Height (px)', value: a.height || 3, min: 2, max: 10, onChange: function (v) { props.setAttributes({ height: v }); } }),
            el(SelectControl, {
              label: 'Position',
              value: a.position || 'top',
              options: [
                { label: 'Fixed Top', value: 'top' },
                { label: 'Fixed Bottom', value: 'bottom' }
              ],
              onChange: function (v) { props.setAttributes({ position: v }); }
            })
          )
        ),
        el('div', blockProps,
          el('div', { style: { fontSize: '0.75rem', color: 'var(--muted-foreground,#71717a)', marginBottom: '4px' } }, 'Reading Progress Bar (' + (a.position || 'top') + ', ' + (a.height || 3) + 'px, 0 KB JS)'),
          el('div', { style: { height: (a.height || 3) + 'px', background: 'var(--primary,#18181b)', width: '45%', borderRadius: '999px' } })
        )
      );
    },
    save: function () { return null; }
  });
})(window.wp);}
if((!E||E["register-form"]!==false)){(()=>{"use strict";const e=window.wp.blocks,s=window.wp.i18n,l=window.wp.blockEditor,n=window.wp.components,t=window.ReactJSXRuntime,o=JSON.parse('{"UU":"shadcn-blocks/register-form"}');(0,e.registerBlockType)(o.UU,{edit:function({attributes:e,setAttributes:o}){const{title:a,subtitle:r,submitLabel:c,autoLogin:i,redirectUrl:d}=e,b=(0,l.useBlockProps)({className:"bcx-card bcx-card__inner",style:{maxWidth:440}});return(0,t.jsxs)(t.Fragment,{children:[(0,t.jsx)(l.InspectorControls,{children:(0,t.jsxs)(n.PanelBody,{title:(0,s.__)("Registration Form Settings","shadcn-blocks"),children:[(0,t.jsx)(n.TextControl,{label:(0,s.__)("Title","shadcn-blocks"),value:a,onChange:e=>o({title:e})}),(0,t.jsx)(n.TextControl,{label:(0,s.__)("Subtitle","shadcn-blocks"),value:r,onChange:e=>o({subtitle:e})}),(0,t.jsx)(n.TextControl,{label:(0,s.__)("Submit Label","shadcn-blocks"),value:c,onChange:e=>o({submitLabel:e})}),(0,t.jsx)(n.ToggleControl,{label:(0,s.__)("Auto-Login After Registration","shadcn-blocks"),checked:i,onChange:e=>o({autoLogin:e})}),(0,t.jsx)(n.TextControl,{label:(0,s.__)("Redirect URL (optional)","shadcn-blocks"),value:d,onChange:e=>o({redirectUrl:e})})]})}),(0,t.jsxs)("div",{...b,children:[(0,t.jsx)("h3",{style:{margin:"0 0 0.25rem"},children:a}),(0,t.jsx)("p",{style:{margin:"0 0 1rem",fontSize:"0.875rem",color:"var(--muted-foreground)"},children:r}),(0,t.jsxs)("div",{style:{display:"grid",gap:10},children:[(0,t.jsx)("input",{className:"bcx-input",placeholder:(0,s.__)("Username","shadcn-blocks"),readOnly:!0}),(0,t.jsx)("input",{className:"bcx-input",placeholder:(0,s.__)("Email","shadcn-blocks"),readOnly:!0}),(0,t.jsx)("input",{className:"bcx-input",type:"password",placeholder:(0,s.__)("Password","shadcn-blocks"),readOnly:!0}),(0,t.jsx)("span",{className:"bcx-btn",children:c})]})]})]})},save:()=>null})})();}
if((!E||E["row"]!==false)){(()=>{"use strict";const e=window.wp.blocks,l=window.wp.blockEditor,a=window.wp.i18n,r=window.wp.components,o=window.ReactJSXRuntime,n={"equal-2":"repeat(2, minmax(0, 1fr))","equal-3":"repeat(3, minmax(0, 1fr))","equal-4":"repeat(4, minmax(0, 1fr))","equal-5":"repeat(5, minmax(0, 1fr))","equal-6":"repeat(6, minmax(0, 1fr))","2fr-1fr":"2fr 1fr","1fr-2fr":"1fr 2fr","3fr-1fr":"3fr 1fr","1fr-2fr-1fr":"1fr 2fr 1fr"},s=JSON.parse('{"UU":"shadcn-blocks/row"}');(0,e.registerBlockType)(s.UU,{edit:function({attributes:e,setAttributes:s}){const{ratio:t,tabletCols:c,mobileCols:u,gap:i,alignItems:b,reverseMobile:m}=e,f=(0,l.useBlockProps)({className:"bcx-row"+(m?" bcx-row--reverse-mobile":""),style:{"--bcx-cols-desktop":n[t]||n["equal-2"],"--bcx-cols-tablet":`repeat(${c}, minmax(0, 1fr))`,"--bcx-cols-mobile":`repeat(${u}, minmax(0, 1fr))`,"--bcx-row-gap":i,"--bcx-align":b}}),d=(0,l.useInnerBlocksProps)(f,{template:[["core/group"],["core/group"]]});return(0,o.jsxs)(o.Fragment,{children:[(0,o.jsx)(l.InspectorControls,{children:(0,o.jsxs)(r.PanelBody,{title:(0,a.__)("Grid Columns & Ratios","shadcn-blocks"),children:[(0,o.jsx)(r.SelectControl,{label:(0,a.__)("Desktop Columns / Ratio","shadcn-blocks"),value:t,options:[{label:"2 Equal Columns",value:"equal-2"},{label:"3 Equal Columns",value:"equal-3"},{label:"4 Equal Columns",value:"equal-4"},{label:"5 Equal Columns",value:"equal-5"},{label:"6 Equal Columns",value:"equal-6"},{label:"2 : 1 Asymmetric",value:"2fr-1fr"},{label:"1 : 2 Asymmetric",value:"1fr-2fr"},{label:"3 : 1 Sidebar",value:"3fr-1fr"},{label:"1 : 2 : 1 Editorial",value:"1fr-2fr-1fr"}],onChange:e=>s({ratio:e})}),(0,o.jsx)(r.RangeControl,{label:(0,a.__)("Tablet Columns","shadcn-blocks"),value:c,min:1,max:4,onChange:e=>s({tabletCols:e})}),(0,o.jsx)(r.RangeControl,{label:(0,a.__)("Mobile Columns","shadcn-blocks"),value:u,min:1,max:2,onChange:e=>s({mobileCols:e})}),(0,o.jsx)(r.SelectControl,{label:(0,a.__)("Grid Gap","shadcn-blocks"),value:i,options:[{label:"Compact (0.75rem)",value:"0.75rem"},{label:"Standard (1.5rem)",value:"1.5rem"},{label:"Relaxed (2.25rem)",value:"2.25rem"},{label:"Wide (3rem)",value:"3rem"}],onChange:e=>s({gap:e})}),(0,o.jsx)(r.SelectControl,{label:(0,a.__)("Vertical Alignment","shadcn-blocks"),value:b,options:[{label:"Stretch",value:"stretch"},{label:"Start",value:"start"},{label:"Center",value:"center"},{label:"End",value:"end"}],onChange:e=>s({alignItems:e})}),(0,o.jsx)(r.ToggleControl,{label:(0,a.__)("Reverse Order on Mobile","shadcn-blocks"),checked:m,onChange:e=>s({reverseMobile:e})})]})}),(0,o.jsx)("div",{...d})]})},save:()=>(0,o.jsx)(l.InnerBlocks.Content,{})})})();}
if((!E||E["search"]!==false)){(()=>{"use strict";const e=window.wp.blocks,n=window.wp.i18n,l=window.wp.blockEditor,s=window.wp.components,a=window.ReactJSXRuntime,o=JSON.parse('{"UU":"shadcn-blocks/search"}');(0,e.registerBlockType)(o.UU,{edit:function({attributes:e,setAttributes:o}){const{mode:c,placeholder:t,buttonLabel:d}=e,i=(0,l.useBlockProps)();return(0,a.jsxs)(a.Fragment,{children:[(0,a.jsx)(l.InspectorControls,{children:(0,a.jsxs)(s.PanelBody,{title:(0,n.__)("Command Search Settings","shadcn-blocks"),children:[(0,a.jsx)(s.SelectControl,{label:(0,n.__)("Display Mode","shadcn-blocks"),value:c,options:[{label:(0,n.__)("Cmd/Ctrl+K Command Dialog","shadcn-blocks"),value:"command"},{label:(0,n.__)("Inline Live Search Bar","shadcn-blocks"),value:"inline"}],onChange:e=>o({mode:e})}),(0,a.jsx)(s.TextControl,{label:(0,n.__)("Input Placeholder","shadcn-blocks"),value:t,onChange:e=>o({placeholder:e})}),"command"===c&&(0,a.jsx)(s.TextControl,{label:(0,n.__)("Trigger Label","shadcn-blocks"),value:d,onChange:e=>o({buttonLabel:e})})]})}),(0,a.jsx)("div",{...i,children:"command"===c?(0,a.jsxs)("span",{className:"bcx-btn bcx-btn--outline",style:{justifyContent:"space-between",minWidth:220},children:[(0,a.jsx)("span",{children:d}),(0,a.jsx)("kbd",{className:"bcx-badge bcx-badge--muted",children:"⌘K"})]}):(0,a.jsx)("input",{type:"search",className:"bcx-input",placeholder:t,readOnly:!0})})]})},save:()=>null})})();}
if((!E||E["section"]!==false)){(()=>{"use strict";const e=window.wp.blocks,l=window.wp.blockEditor,a=window.wp.i18n,n=window.wp.components,c=window.ReactJSXRuntime,s=JSON.parse('{"UU":"shadcn-blocks/section"}');(0,e.registerBlockType)(s.UU,{edit:function({attributes:e,setAttributes:s}){const{maxWidth:o,surface:t,padding:i,sticky:d,stickyOffset:r,clickableUrl:b,bgImage:k,overlayOpacity:_}=e,u=["bcx-section",`bcx-section--surface-${t}`,`bcx-section--pad-${i}`,d?"bcx-section--sticky":""].filter(Boolean).join(" "),h=(0,l.useBlockProps)({className:u,style:k?{backgroundImage:`url(${k})`,backgroundSize:"cover",backgroundPosition:"center"}:void 0}),g=(0,l.useInnerBlocksProps)({className:`bcx-section__inner bcx-section__inner--${o}`});return(0,c.jsxs)(c.Fragment,{children:[(0,c.jsxs)(l.InspectorControls,{children:[(0,c.jsxs)(n.PanelBody,{title:(0,a.__)("Section Layout","shadcn-blocks"),children:[(0,c.jsx)(n.SelectControl,{label:(0,a.__)("Content Width","shadcn-blocks"),value:o,options:[{label:(0,a.__)("Content (768px)","shadcn-blocks"),value:"content"},{label:(0,a.__)("Wide (1280px)","shadcn-blocks"),value:"wide"},{label:(0,a.__)("Full Bleed","shadcn-blocks"),value:"full"}],onChange:e=>s({maxWidth:e})}),(0,c.jsx)(n.SelectControl,{label:(0,a.__)("Surface","shadcn-blocks"),value:t,options:[{label:(0,a.__)("Transparent","shadcn-blocks"),value:"transparent"},{label:(0,a.__)("Background","shadcn-blocks"),value:"background"},{label:(0,a.__)("Card","shadcn-blocks"),value:"card"},{label:(0,a.__)("Muted","shadcn-blocks"),value:"muted"},{label:(0,a.__)("Primary","shadcn-blocks"),value:"primary"}],onChange:e=>s({surface:e})}),(0,c.jsx)(n.SelectControl,{label:(0,a.__)("Vertical Padding","shadcn-blocks"),value:i,options:[{label:(0,a.__)("None","shadcn-blocks"),value:"none"},{label:(0,a.__)("Small","shadcn-blocks"),value:"sm"},{label:(0,a.__)("Medium (Default)","shadcn-blocks"),value:"md"},{label:(0,a.__)("Large","shadcn-blocks"),value:"lg"}],onChange:e=>s({padding:e})}),(0,c.jsx)(n.ToggleControl,{label:(0,a.__)("Sticky Section","shadcn-blocks"),checked:d,onChange:e=>s({sticky:e})}),d&&(0,c.jsx)(n.RangeControl,{label:(0,a.__)("Sticky Top Offset (px)","shadcn-blocks"),value:r,min:0,max:200,onChange:e=>s({stickyOffset:e})}),(0,c.jsx)(n.TextControl,{label:(0,a.__)("Clickable Card URL (optional)","shadcn-blocks"),value:b,onChange:e=>s({clickableUrl:e})})]}),(0,c.jsxs)(n.PanelBody,{title:(0,a.__)("Background Media","shadcn-blocks"),initialOpen:!1,children:[(0,c.jsx)(l.MediaUploadCheck,{children:(0,c.jsx)(l.MediaUpload,{onSelect:e=>s({bgImage:e.url||""}),allowedTypes:["image"],render:({open:e})=>(0,c.jsxs)("div",{style:{display:"flex",gap:8,marginBottom:12},children:[(0,c.jsx)(n.Button,{variant:"secondary",onClick:e,children:k?(0,a.__)("Change Image","shadcn-blocks"):(0,a.__)("Select Image","shadcn-blocks")}),k&&(0,c.jsx)(n.Button,{isDestructive:!0,variant:"link",onClick:()=>s({bgImage:""}),children:(0,a.__)("Clear","shadcn-blocks")})]})})}),k&&(0,c.jsx)(n.RangeControl,{label:(0,a.__)("Overlay Opacity (%)","shadcn-blocks"),value:_,min:0,max:95,onChange:e=>s({overlayOpacity:e})})]})]}),(0,c.jsx)("section",{...h,children:(0,c.jsx)("div",{...g})})]})},save:()=>(0,c.jsx)(l.InnerBlocks.Content,{})})})();}
if((!E||E["shape-divider"]!==false)){(()=>{"use strict";const e=window.wp.blocks,l=window.wp.i18n,a=window.wp.blockEditor,o=window.wp.components,n=window.ReactJSXRuntime,i={wave:"M0,64 C320,120 640,0 960,64 C1120,96 1280,88 1440,64 L1440,120 L0,120 Z",curve:"M0,0 Q720,120 1440,0 L1440,120 L0,120 Z",tilt:"M0,120 L1440,0 L1440,120 Z",triangle:"M0,120 L720,12 L1440,120 Z",mountains:"M0,120 L260,36 L520,92 L840,18 L1120,86 L1440,28 L1440,120 Z",zigzag:"M0,120 L120,40 L240,120 L360,40 L480,120 L600,40 L720,120 L840,40 L960,120 L1080,40 L1200,120 L1320,40 L1440,120 Z"},s=JSON.parse('{"UU":"shadcn-blocks/shape-divider"}');(0,e.registerBlockType)(s.UU,{edit:function({attributes:e,setAttributes:s}){const{shape:r,layers:t,height:c,colorToken:d,flipX:h,flipY:p}=e,u=["bcx-shape-divider",h?"bcx-shape-divider--flip-x":"",p?"bcx-shape-divider--flip-y":""].filter(Boolean).join(" "),b=(0,a.useBlockProps)({className:u,style:{"--bcx-divider-h":`${c}px`,color:`var(--${d})`}}),v=i[r]||i.wave;return(0,n.jsxs)(n.Fragment,{children:[(0,n.jsx)(a.InspectorControls,{children:(0,n.jsxs)(o.PanelBody,{title:(0,l.__)("Shape Divider Settings","shadcn-blocks"),children:[(0,n.jsx)(o.SelectControl,{label:(0,l.__)("Shape","shadcn-blocks"),value:r,options:[{label:"Wave",value:"wave"},{label:"Curve",value:"curve"},{label:"Tilt",value:"tilt"},{label:"Triangle",value:"triangle"},{label:"Mountains",value:"mountains"},{label:"Zigzag",value:"zigzag"}],onChange:e=>s({shape:e})}),(0,n.jsx)(o.RangeControl,{label:(0,l.__)("Stacked Layers","shadcn-blocks"),value:t,min:1,max:3,onChange:e=>s({layers:e})}),(0,n.jsx)(o.RangeControl,{label:(0,l.__)("Height (px)","shadcn-blocks"),value:c,min:24,max:220,onChange:e=>s({height:e})}),(0,n.jsx)(o.SelectControl,{label:(0,l.__)("Color Token","shadcn-blocks"),value:d,options:[{label:"Background",value:"background"},{label:"Muted",value:"muted"},{label:"Card",value:"card"},{label:"Primary",value:"primary"}],onChange:e=>s({colorToken:e})}),(0,n.jsx)(o.ToggleControl,{label:(0,l.__)("Flip Horizontal","shadcn-blocks"),checked:h,onChange:e=>s({flipX:e})}),(0,n.jsx)(o.ToggleControl,{label:(0,l.__)("Flip Vertical","shadcn-blocks"),checked:p,onChange:e=>s({flipY:e})})]})}),(0,n.jsx)("div",{...b,children:(0,n.jsxs)("svg",{viewBox:"0 0 1440 120",preserveAspectRatio:"none",children:[t>=3&&(0,n.jsx)("path",{d:v,fill:"currentColor",opacity:"0.25",transform:"translate(0, -14)"}),t>=2&&(0,n.jsx)("path",{d:v,fill:"currentColor",opacity:"0.5",transform:"translate(0, -7)"}),(0,n.jsx)("path",{d:v,fill:"currentColor"})]})})]})},save:()=>null})})();}
if((!E||E["show-more"]!==false)){(()=>{"use strict";const e=window.wp.blocks,s=window.wp.blockEditor,n=window.wp.i18n,o=window.wp.components,l=window.ReactJSXRuntime,a=JSON.parse('{"UU":"shadcn-blocks/show-more"}');(0,e.registerBlockType)(a.UU,{edit:function({attributes:e,setAttributes:a}){const{collapsedHeight:c,moreLabel:t,lessLabel:d,fadeMask:r}=e,i=(0,s.useBlockProps)({className:"bcx-show-more is-expanded"}),b=(0,s.useInnerBlocksProps)({className:"bcx-show-more__body"});return(0,l.jsxs)(l.Fragment,{children:[(0,l.jsx)(s.InspectorControls,{children:(0,l.jsxs)(o.PanelBody,{title:(0,n.__)("Show More Settings","shadcn-blocks"),children:[(0,l.jsx)(o.RangeControl,{label:(0,n.__)("Collapsed Height (px)","shadcn-blocks"),value:c,min:60,max:600,onChange:e=>a({collapsedHeight:e})}),(0,l.jsx)(o.TextControl,{label:(0,n.__)("Expand Label","shadcn-blocks"),value:t,onChange:e=>a({moreLabel:e})}),(0,l.jsx)(o.TextControl,{label:(0,n.__)("Collapse Label","shadcn-blocks"),value:d,onChange:e=>a({lessLabel:e})}),(0,l.jsx)(o.ToggleControl,{label:(0,n.__)("Fade Gradient Mask","shadcn-blocks"),checked:r,onChange:e=>a({fadeMask:e})})]})}),(0,l.jsxs)("div",{...i,children:[(0,l.jsx)("div",{...b}),(0,l.jsx)("div",{style:{marginTop:12},children:(0,l.jsx)("span",{className:"bcx-btn bcx-btn--outline bcx-btn--sm",children:t})})]})]})},save:()=>(0,l.jsx)(s.InnerBlocks.Content,{})})})();}
if((!E||E["skeleton"]!==false)){(function (wp) {
  var el = wp.element.createElement;
  var InspectorControls = wp.blockEditor.InspectorControls;
  var useBlockProps = wp.blockEditor.useBlockProps;
  var PanelBody = wp.components.PanelBody;
  var SelectControl = wp.components.SelectControl;
  var RangeControl = wp.components.RangeControl;

  wp.blocks.registerBlockType('shadcn-blocks/skeleton', {
    edit: function (props) {
      var a = props.attributes;
      var blockProps = useBlockProps({ className: 'bcx-skeleton-group bcx-skeleton-group--' + (a.variant || 'card') });
      return el(wp.element.Fragment, null,
        el(InspectorControls, null,
          el(PanelBody, { title: 'Skeleton Settings', initialOpen: true },
            el(SelectControl, {
              label: 'Variant',
              value: a.variant,
              options: [
                { label: 'Card', value: 'card' },
                { label: 'Text', value: 'text' },
                { label: 'Avatar', value: 'avatar' },
                { label: 'Table', value: 'table' }
              ],
              onChange: function (v) { props.setAttributes({ variant: v }); }
            }),
            el(RangeControl, { label: 'Lines', value: a.lines, min: 1, max: 10, onChange: function (v) { props.setAttributes({ lines: v }); } })
          )
        ),
        el('div', blockProps,
          a.variant === 'card' ? el('div', { className: 'bcx-skeleton bcx-skeleton--media' }) : null,
          el('div', { className: 'bcx-skeleton', style: { inlineSize: '100%' } }),
          el('div', { className: 'bcx-skeleton', style: { inlineSize: '65%' } })
        )
      );
    },
    save: function () { return null; }
  });
})(window.wp);}
if((!E||E["slider"]!==false)){(()=>{"use strict";const e=window.wp.blocks,s=window.wp.blockEditor,o=window.wp.i18n,l=window.wp.components,n=window.ReactJSXRuntime,a=JSON.parse('{"UU":"shadcn-blocks/slider"}');(0,e.registerBlockType)(a.UU,{edit:function({attributes:e,setAttributes:a}){const{slidesPerView:c,gap:r,loop:t,autoplayMs:i,showDots:d,showArrows:h}=e,w=(0,s.useBlockProps)({className:"bcx-slider"}),p=(0,s.useInnerBlocksProps)({className:"bcx-slider__track",style:{"--bcx-slides-per-view":c,"--bcx-gap":r}},{template:[["core/group"],["core/group"]]});return(0,n.jsxs)(n.Fragment,{children:[(0,n.jsx)(s.InspectorControls,{children:(0,n.jsxs)(l.PanelBody,{title:(0,o.__)("Slider Settings","shadcn-blocks"),children:[(0,n.jsx)(l.RangeControl,{label:(0,o.__)("Slides Per View","shadcn-blocks"),value:c,min:1,max:4,onChange:e=>a({slidesPerView:e})}),(0,n.jsx)(l.TextControl,{label:(0,o.__)("Gap (CSS)","shadcn-blocks"),value:r,onChange:e=>a({gap:e})}),(0,n.jsx)(l.RangeControl,{label:(0,o.__)("Autoplay Interval (ms, 0 = off)","shadcn-blocks"),value:i,min:0,max:1e4,step:500,onChange:e=>a({autoplayMs:e})}),(0,n.jsx)(l.ToggleControl,{label:(0,o.__)("Loop Slides","shadcn-blocks"),checked:t,onChange:e=>a({loop:e})}),(0,n.jsx)(l.ToggleControl,{label:(0,o.__)("Show Prev/Next Arrows","shadcn-blocks"),checked:h,onChange:e=>a({showArrows:e})}),(0,n.jsx)(l.ToggleControl,{label:(0,o.__)("Show Pagination Dots","shadcn-blocks"),checked:d,onChange:e=>a({showDots:e})})]})}),(0,n.jsx)("div",{...w,children:(0,n.jsx)("div",{className:"bcx-slider__viewport",children:(0,n.jsx)("div",{...p})})})]})},save:()=>(0,n.jsx)(s.InnerBlocks.Content,{})})})();}
if((!E||E["social-share"]!==false)){(()=>{"use strict";const n=window.wp.blocks,s=window.wp.i18n,e=window.wp.blockEditor,c=window.wp.components,t=window.ReactJSXRuntime,l=JSON.parse('{"UU":"shadcn-blocks/social-share"}');(0,n.registerBlockType)(l.UU,{edit:function({attributes:n,setAttributes:l}){const{label:o,showCopy:a}=n,b=(0,e.useBlockProps)({style:{display:"flex",alignItems:"center",gap:"0.5rem",flexWrap:"wrap"}});return(0,t.jsxs)(t.Fragment,{children:[(0,t.jsx)(e.InspectorControls,{children:(0,t.jsxs)(c.PanelBody,{title:(0,s.__)("Social Share Settings","shadcn-blocks"),children:[(0,t.jsx)(c.TextControl,{label:(0,s.__)("Label","shadcn-blocks"),value:o,onChange:n=>l({label:n})}),(0,t.jsx)(c.ToggleControl,{label:(0,s.__)("Include Copy Link Button","shadcn-blocks"),checked:a,onChange:n=>l({showCopy:n})})]})}),(0,t.jsxs)("div",{...b,children:[o&&(0,t.jsx)("span",{style:{fontSize:"0.875rem",fontWeight:500},children:o}),(0,t.jsx)("span",{className:"bcx-btn bcx-btn--outline bcx-btn--sm",children:"X"}),(0,t.jsx)("span",{className:"bcx-btn bcx-btn--outline bcx-btn--sm",children:"LinkedIn"}),(0,t.jsx)("span",{className:"bcx-btn bcx-btn--outline bcx-btn--sm",children:"Facebook"}),(0,t.jsx)("span",{className:"bcx-btn bcx-btn--outline bcx-btn--sm",children:"Email"}),a&&(0,t.jsx)("span",{className:"bcx-btn bcx-btn--secondary bcx-btn--sm",children:(0,s.__)("Copy Link","shadcn-blocks")})]})]})},save:()=>null})})();}
if((!E||E["spacer"]!==false)){(()=>{"use strict";const e=window.wp.blocks,s=window.wp.i18n,n=window.wp.blockEditor,o=window.wp.components,t=window.ReactJSXRuntime,a=JSON.parse('{"UU":"shadcn-blocks/spacer"}');(0,e.registerBlockType)(a.UU,{edit:function({attributes:e,setAttributes:a}){const{desktopHeight:l,tabletHeight:i,mobileHeight:c,showDivider:r}=e,d=(0,n.useBlockProps)({className:"bcx-spacer",style:{"--bcx-space-desktop":`${l}px`,"--bcx-space-tablet":`${i}px`,"--bcx-space-mobile":`${c}px`,border:"1px dashed var(--border)"}});return(0,t.jsxs)(t.Fragment,{children:[(0,t.jsx)(n.InspectorControls,{children:(0,t.jsxs)(o.PanelBody,{title:(0,s.__)("Spacer Dimensions","shadcn-blocks"),children:[(0,t.jsx)(o.RangeControl,{label:(0,s.__)("Desktop Height (px)","shadcn-blocks"),value:l,min:4,max:240,onChange:e=>a({desktopHeight:e})}),(0,t.jsx)(o.RangeControl,{label:(0,s.__)("Tablet Height (px)","shadcn-blocks"),value:i,min:4,max:200,onChange:e=>a({tabletHeight:e})}),(0,t.jsx)(o.RangeControl,{label:(0,s.__)("Mobile Height (px)","shadcn-blocks"),value:c,min:4,max:160,onChange:e=>a({mobileHeight:e})}),(0,t.jsx)(o.ToggleControl,{label:(0,s.__)("Show Center Divider Line","shadcn-blocks"),checked:r,onChange:e=>a({showDivider:e})})]})}),(0,t.jsx)("div",{...d,children:r&&(0,t.jsx)("span",{className:"bcx-spacer__line"})})]})},save:()=>null})})();}
if((!E||E["split-content"]!==false)){(()=>{"use strict";const e=window.wp.blocks,l=window.wp.blockEditor,t=window.wp.i18n,s=window.wp.components,a=window.ReactJSXRuntime,n=JSON.parse('{"UU":"shadcn-blocks/split-content"}');(0,e.registerBlockType)(n.UU,{edit:function({attributes:e,setAttributes:n}){const{mediaPosition:i,mediaUrl:o,mediaAlt:c,aspectRatio:d,mobileMediaFirst:r}=e,b=["bcx-split","end"===i?"bcx-split--media-end":"",r?"bcx-split--mobile-media-first":""].filter(Boolean).join(" "),p=(0,l.useBlockProps)({className:b}),h=(0,l.useInnerBlocksProps)({className:"bcx-split__content"},{template:[["core/heading",{content:"Built for speed"}],["core/paragraph",{content:"Pair crisp media with arbitrary Gutenberg blocks."}]]});return(0,a.jsxs)(a.Fragment,{children:[(0,a.jsx)(l.InspectorControls,{children:(0,a.jsxs)(s.PanelBody,{title:(0,t.__)("Split Content Settings","shadcn-blocks"),children:[(0,a.jsx)(s.SelectControl,{label:(0,t.__)("Media Placement","shadcn-blocks"),value:i,options:[{label:(0,t.__)("Start (Left in LTR)","shadcn-blocks"),value:"start"},{label:(0,t.__)("End (Right in LTR)","shadcn-blocks"),value:"end"}],onChange:e=>n({mediaPosition:e})}),(0,a.jsx)(s.SelectControl,{label:(0,t.__)("Aspect Ratio","shadcn-blocks"),value:d,options:[{label:"16:9",value:"16/9"},{label:"4:3",value:"4/3"},{label:"1:1",value:"1/1"},{label:"Auto",value:"auto"}],onChange:e=>n({aspectRatio:e})}),(0,a.jsx)(s.ToggleControl,{label:(0,t.__)("Show Media First on Mobile","shadcn-blocks"),checked:r,onChange:e=>n({mobileMediaFirst:e})}),(0,a.jsx)(l.MediaUploadCheck,{children:(0,a.jsx)(l.MediaUpload,{onSelect:e=>n({mediaUrl:e.url||"",mediaAlt:e.alt||""}),allowedTypes:["image"],render:({open:e})=>(0,a.jsxs)("div",{style:{display:"flex",gap:8,marginBottom:12},children:[(0,a.jsx)(s.Button,{variant:"secondary",onClick:e,children:o?(0,t.__)("Change Media","shadcn-blocks"):(0,t.__)("Select Image","shadcn-blocks")}),o&&(0,a.jsx)(s.Button,{isDestructive:!0,variant:"link",onClick:()=>n({mediaUrl:""}),children:(0,t.__)("Remove","shadcn-blocks")})]})})}),(0,a.jsx)(s.TextControl,{label:(0,t.__)("Alt Text","shadcn-blocks"),value:c,onChange:e=>n({mediaAlt:e})})]})}),(0,a.jsxs)("div",{...p,children:[(0,a.jsx)("div",{className:"bcx-split__media",style:{aspectRatio:d},children:o?(0,a.jsx)("img",{src:o,alt:c}):(0,a.jsx)("div",{style:{padding:"4rem 2rem",textAlign:"center",color:"var(--muted-foreground)"},children:(0,t.__)("Select split media in inspector","shadcn-blocks")})}),(0,a.jsx)("div",{...h})]})]})},save:()=>(0,a.jsx)(l.InnerBlocks.Content,{})})})();}
if((!E||E["star-rating"]!==false)){(function(wp){var el=wp.element.createElement,IC=wp.blockEditor.InspectorControls,ubp=wp.blockEditor.useBlockProps,PB=wp.components.PanelBody,RC=wp.components.RangeControl,TC=wp.components.TextControl,SC=wp.components.SelectControl,TG=wp.components.ToggleControl;wp.blocks.registerBlockType('shadcn-blocks/star-rating',{edit:function(p){var a=p.attributes,bp=ubp({className:'bcx-rating'});return el(wp.element.Fragment,null,el(IC,null,el(PB,{title:'Rating Settings',initialOpen:true},el(RC,{label:'Rating',value:a.rating,min:0,max:a.maxStars||5,step:0.1,onChange:function(v){p.setAttributes({rating:v});}}),el(RC,{label:'Max Stars',value:a.maxStars,min:3,max:10,onChange:function(v){p.setAttributes({maxStars:v});}}),el(TC,{label:'Label',value:a.label,onChange:function(v){p.setAttributes({label:v});}}),el(SC,{label:'Size',value:a.size,options:[{label:'Small',value:'sm'},{label:'Medium',value:'md'},{label:'Large',value:'lg'}],onChange:function(v){p.setAttributes({size:v});}}),el(TG,{label:'Output AggregateRating JSON-LD',checked:!!a.enableSchema,onChange:function(v){p.setAttributes({enableSchema:v});}}),a.enableSchema&&el(TC,{label:'Reviewed Item Name',value:a.itemName,onChange:function(v){p.setAttributes({itemName:v});}}))),el('div',bp,el('span',{style:{color:'#f59e0b'}},'★★★★★ '),el('strong',null,(a.rating||4.9)+'/'+(a.maxStars||5)+' '),el('span',{style:{opacity:0.75}},a.label)));},save:function(){return null;}});})(window.wp);}
if((!E||E["steps"]!==false)){(()=>{"use strict";const e=window.wp.blocks,t=window.wp.i18n,s=window.wp.blockEditor,n=window.wp.components,l=window.ReactJSXRuntime,o=JSON.parse('{"UU":"shadcn-blocks/steps"}');(0,e.registerBlockType)(o.UU,{edit:function({attributes:e,setAttributes:o}){const{layout:a,items:i}=e,c=(0,s.useBlockProps)({className:`bcx-steps bcx-steps--${a}`}),r=(e,t,s)=>o({items:i.map((n,l)=>l===e?{...n,[t]:s}:n)});return(0,l.jsxs)(l.Fragment,{children:[(0,l.jsxs)(s.InspectorControls,{children:[(0,l.jsx)(n.PanelBody,{title:(0,t.__)("Steps Layout","shadcn-blocks"),children:(0,l.jsx)(n.SelectControl,{label:(0,t.__)("Orientation","shadcn-blocks"),value:a,options:[{label:"Horizontal Grid",value:"horizontal"},{label:"Vertical Rail",value:"vertical"}],onChange:e=>o({layout:e})})}),(0,l.jsxs)(n.PanelBody,{title:(0,t.__)("Step Items","shadcn-blocks"),children:[i.map((e,s)=>(0,l.jsxs)("div",{style:{borderBottom:"1px solid #ddd",paddingBottom:10,marginBottom:10},children:[(0,l.jsx)(n.TextControl,{label:(0,t.__)("Step Number","shadcn-blocks"),value:e.number,onChange:e=>r(s,"number",e)}),(0,l.jsx)(n.TextControl,{label:(0,t.__)("Badge (optional)","shadcn-blocks"),value:e.badge||"",onChange:e=>r(s,"badge",e)}),(0,l.jsx)(n.TextControl,{label:(0,t.__)("Title","shadcn-blocks"),value:e.title,onChange:e=>r(s,"title",e)}),(0,l.jsx)(n.TextareaControl,{label:(0,t.__)("Description","shadcn-blocks"),value:e.description,onChange:e=>r(s,"description",e)}),(0,l.jsx)(n.Button,{isDestructive:!0,variant:"link",onClick:()=>o({items:i.filter((e,t)=>t!==s)}),children:(0,t.__)("Remove","shadcn-blocks")})]},s)),(0,l.jsx)(n.Button,{variant:"secondary",onClick:()=>o({items:[...i,{number:`0${i.length+1}`,badge:"",title:"Next Step",description:"Step details."}]}),children:(0,t.__)("Add Step","shadcn-blocks")})]})]}),(0,l.jsx)("div",{...c,children:i.map((e,t)=>(0,l.jsxs)("div",{className:"bcx-card bcx-card__inner bcx-steps__item",children:[(0,l.jsxs)("div",{style:{display:"flex",alignItems:"center",justifyContent:"space-between",marginBottom:8},children:[(0,l.jsx)("span",{className:"bcx-steps__num",children:e.number}),e.badge&&(0,l.jsx)("span",{className:"bcx-badge bcx-badge--secondary",children:e.badge})]}),(0,l.jsx)("strong",{style:{display:"block",marginBottom:4},children:e.title}),(0,l.jsx)("p",{style:{margin:0,fontSize:"0.875rem",color:"var(--muted-foreground)"},children:e.description})]},t))})]})},save:()=>null})})();}
if((!E||E["table-of-contents"]!==false)){(()=>{"use strict";const e=window.wp.blocks,l=window.wp.i18n,s=window.wp.blockEditor,n=window.wp.components,c=window.ReactJSXRuntime,t=JSON.parse('{"UU":"shadcn-blocks/table-of-contents"}');(0,e.registerBlockType)(t.UU,{edit:function({attributes:e,setAttributes:t}){const{title:o,maxDepth:a,defaultOpen:i,scrollspy:d}=e,r=(0,s.useBlockProps)({className:"bcx-card bcx-card__inner"});return(0,c.jsxs)(c.Fragment,{children:[(0,c.jsx)(s.InspectorControls,{children:(0,c.jsxs)(n.PanelBody,{title:(0,l.__)("Table of Contents Settings","shadcn-blocks"),children:[(0,c.jsx)(n.TextControl,{label:(0,l.__)("Title","shadcn-blocks"),value:o,onChange:e=>t({title:e})}),(0,c.jsx)(n.RangeControl,{label:(0,l.__)("Max Heading Level (H2-H4)","shadcn-blocks"),value:a,min:2,max:4,onChange:e=>t({maxDepth:e})}),(0,c.jsx)(n.ToggleControl,{label:(0,l.__)("Expanded by Default","shadcn-blocks"),checked:i,onChange:e=>t({defaultOpen:e})}),(0,c.jsx)(n.ToggleControl,{label:(0,l.__)("Enable Scrollspy Highlight","shadcn-blocks"),checked:d,onChange:e=>t({scrollspy:e})})]})}),(0,c.jsxs)("div",{...r,children:[(0,c.jsx)("strong",{style:{display:"block",marginBottom:8},children:o}),(0,c.jsxs)("ul",{className:"bcx-toc__list",children:[(0,c.jsx)("li",{children:(0,c.jsx)("span",{className:"bcx-toc__link",children:"1. Introduction (auto-detected)"})}),(0,c.jsx)("li",{className:"bcx-toc__item--h3",children:(0,c.jsx)("span",{className:"bcx-toc__link",children:"1.1 Key Specifications"})}),(0,c.jsx)("li",{children:(0,c.jsx)("span",{className:"bcx-toc__link",children:"2. Summary"})})]})]})]})},save:()=>null})})();}
if((!E||E["tabs"]!==false)){(function (wp) {
  var el = wp.element.createElement;
  var InspectorControls = wp.blockEditor.InspectorControls;
  var useBlockProps = wp.blockEditor.useBlockProps;
  var PanelBody = wp.components.PanelBody;
  var ToggleControl = wp.components.ToggleControl;
  var TextControl = wp.components.TextControl;
  var TextareaControl = wp.components.TextareaControl;
  var Button = wp.components.Button;

  wp.blocks.registerBlockType('shadcn-blocks/tabs', {
    edit: function (props) {
      var a = props.attributes;
      var items = Array.isArray(a.items) ? a.items : [];
      var blockProps = useBlockProps({ className: 'bcx-tabs' });

      function updateItem(idx, key, val) {
        var next = items.map(function (it, i) {
          if (i !== idx) return it;
          var copy = Object.assign({}, it);
          copy[key] = val;
          return copy;
        });
        props.setAttributes({ items: next });
      }

      return el(wp.element.Fragment, null,
        el(InspectorControls, null,
          el(PanelBody, { title: 'Tabs Settings', initialOpen: true },
            el(ToggleControl, { label: 'Sync active tab to URL hash', checked: !!a.syncHash, onChange: function (v) { props.setAttributes({ syncHash: v }); } })
          ),
          el(PanelBody, { title: 'Tabs (' + items.length + ')', initialOpen: true },
            items.map(function (it, idx) {
              return el('div', { key: idx, style: { marginBottom: '12px', paddingBottom: '12px', borderBottom: '1px solid #e4e4e7' } },
                el(TextControl, { label: 'Tab Label', value: it.label || '', onChange: function (v) { updateItem(idx, 'label', v); } }),
                el(TextControl, { label: 'Slug (for URL hash)', value: it.slug || '', onChange: function (v) { updateItem(idx, 'slug', v); } }),
                el(TextareaControl, { label: 'Panel Content', value: it.content || '', onChange: function (v) { updateItem(idx, 'content', v); } }),
                el(Button, { isDestructive: true, isSmall: true, onClick: function () { props.setAttributes({ items: items.filter(function (_, i) { return i !== idx; }) }); } }, 'Remove')
              );
            }),
            el(Button, { variant: 'secondary', onClick: function () { props.setAttributes({ items: items.concat([{ label: 'New Tab', slug: 'tab-' + (items.length + 1), content: 'Tab panel content.' }]) }); } }, '+ Add Tab')
          )
        ),
        el('div', blockProps,
          el('div', { className: 'bcx-tabs__list', role: 'tablist' },
            items.map(function (it, idx) {
              return el('button', { key: idx, type: 'button', className: 'bcx-tabs__trigger' + (idx === 0 ? ' is-active' : ''), role: 'tab', 'aria-selected': idx === 0 ? 'true' : 'false' }, it.label || 'Tab');
            })
          ),
          items[0] ? el('div', { className: 'bcx-tabs__panel is-active' }, items[0].content || '') : null
        )
      );
    },
    save: function () { return null; }
  });
})(window.wp);}
if((!E||E["team-member"]!==false)){(()=>{"use strict";const e=window.wp.blocks,l=window.wp.i18n,a=window.wp.blockEditor,n=window.wp.components,s=window.ReactJSXRuntime,o=JSON.parse('{"UU":"shadcn-blocks/team-member"}');(0,e.registerBlockType)(o.UU,{edit:function({attributes:e,setAttributes:o}){const{authorMode:r,name:t,role:c,bio:i,avatarUrl:d,githubUrl:h,twitterUrl:b,linkedinUrl:x}=e,g=(0,a.useBlockProps)({className:"bcx-card bcx-card--hover bcx-card__inner"});return(0,s.jsxs)(s.Fragment,{children:[(0,s.jsx)(a.InspectorControls,{children:(0,s.jsxs)(n.PanelBody,{title:(0,l.__)("Profile Settings","shadcn-blocks"),children:[(0,s.jsx)(n.ToggleControl,{label:(0,l.__)("Auto-Bind Current Post Author","shadcn-blocks"),checked:r,onChange:e=>o({authorMode:e})}),!r&&(0,s.jsxs)(s.Fragment,{children:[(0,s.jsx)(n.TextControl,{label:(0,l.__)("Name","shadcn-blocks"),value:t,onChange:e=>o({name:e})}),(0,s.jsx)(n.TextControl,{label:(0,l.__)("Role / Badge","shadcn-blocks"),value:c,onChange:e=>o({role:e})}),(0,s.jsx)(n.TextareaControl,{label:(0,l.__)("Bio","shadcn-blocks"),value:i,onChange:e=>o({bio:e})}),(0,s.jsx)(a.MediaUploadCheck,{children:(0,s.jsx)(a.MediaUpload,{onSelect:e=>o({avatarUrl:e.url||""}),allowedTypes:["image"],render:({open:e})=>(0,s.jsx)(n.Button,{variant:"secondary",onClick:e,children:d?(0,l.__)("Change Avatar","shadcn-blocks"):(0,l.__)("Select Avatar","shadcn-blocks")})})})]}),(0,s.jsx)(n.TextControl,{label:(0,l.__)("GitHub URL","shadcn-blocks"),value:h,onChange:e=>o({githubUrl:e})}),(0,s.jsx)(n.TextControl,{label:(0,l.__)("X / Twitter URL","shadcn-blocks"),value:b,onChange:e=>o({twitterUrl:e})}),(0,s.jsx)(n.TextControl,{label:(0,l.__)("LinkedIn URL","shadcn-blocks"),value:x,onChange:e=>o({linkedinUrl:e})})]})}),(0,s.jsxs)("article",{...g,children:[(0,s.jsxs)("div",{style:{display:"flex",alignItems:"center",gap:"0.875rem",marginBottom:"0.75rem"},children:[(0,s.jsx)("span",{className:"bcx-avatar bcx-avatar--lg",children:d?(0,s.jsx)("img",{src:d,alt:t}):(t||"U").slice(0,2).toUpperCase()}),(0,s.jsxs)("div",{children:[(0,s.jsx)("strong",{style:{display:"block"},children:r?(0,l.__)("(Current Post Author)","shadcn-blocks"):t}),c&&(0,s.jsx)("span",{className:"bcx-badge bcx-badge--secondary",style:{marginTop:4},children:c})]})]}),(0,s.jsx)("p",{style:{margin:0,fontSize:"0.875rem",color:"var(--muted-foreground)"},children:i})]})]})},save:()=>null})})();}
if((!E||E["testimonial"]!==false)){(()=>{"use strict";const e=window.wp.blocks,l=window.wp.i18n,o=window.wp.blockEditor,n=window.wp.components,t=window.ReactJSXRuntime,a=JSON.parse('{"UU":"shadcn-blocks/testimonial"}');(0,e.registerBlockType)(a.UU,{edit:function({attributes:e,setAttributes:a}){const{items:s,columns:r,layout:i}=e,c="scroller"===i,d=(0,o.useBlockProps)({className:c?"bcx-scroller":"bcx-row",style:c?{"--bcx-scroller-item-w":"20rem"}:{"--bcx-cols-desktop":`repeat(${r}, minmax(0, 1fr))`,"--bcx-cols-tablet":"repeat(2, minmax(0, 1fr))","--bcx-cols-mobile":"1fr"}}),m=(e,l,o)=>a({items:s.map((n,t)=>t===e?{...n,[l]:o}:n)});return(0,t.jsxs)(t.Fragment,{children:[(0,t.jsxs)(o.InspectorControls,{children:[(0,t.jsxs)(n.PanelBody,{title:(0,l.__)("Testimonials Settings","shadcn-blocks"),children:[(0,t.jsx)(n.SelectControl,{label:(0,l.__)("Layout","shadcn-blocks"),value:i,options:[{label:"Grid",value:"grid"},{label:"Horizontal Scroller",value:"scroller"}],onChange:e=>a({layout:e})}),!c&&(0,t.jsx)(n.RangeControl,{label:(0,l.__)("Columns","shadcn-blocks"),value:r,min:1,max:3,onChange:e=>a({columns:e})})]}),(0,t.jsxs)(n.PanelBody,{title:(0,l.__)("Testimonial Items","shadcn-blocks"),children:[s.map((e,o)=>(0,t.jsxs)("div",{style:{borderBottom:"1px solid #ddd",paddingBottom:10,marginBottom:10},children:[(0,t.jsx)(n.TextareaControl,{label:(0,l.__)("Quote","shadcn-blocks"),value:e.quote,onChange:e=>m(o,"quote",e)}),(0,t.jsx)(n.TextControl,{label:(0,l.__)("Author","shadcn-blocks"),value:e.author,onChange:e=>m(o,"author",e)}),(0,t.jsx)(n.TextControl,{label:(0,l.__)("Role / Company","shadcn-blocks"),value:e.role,onChange:e=>m(o,"role",e)}),(0,t.jsx)(n.TextControl,{label:(0,l.__)("Avatar Image URL (optional)","shadcn-blocks"),value:e.avatarUrl||"",onChange:e=>m(o,"avatarUrl",e)}),(0,t.jsx)(n.RangeControl,{label:(0,l.__)("Rating (1-5)","shadcn-blocks"),value:e.rating||5,min:1,max:5,onChange:e=>m(o,"rating",e)}),(0,t.jsx)(n.Button,{isDestructive:!0,variant:"link",onClick:()=>a({items:s.filter((e,l)=>l!==o)}),children:(0,l.__)("Remove","shadcn-blocks")})]},o)),(0,t.jsx)(n.Button,{variant:"secondary",onClick:()=>a({items:[...s,{quote:"Great experience.",author:"Alex Doe",role:"Customer",rating:5}]}),children:(0,l.__)("Add Testimonial","shadcn-blocks")})]})]}),(0,t.jsx)("div",{...d,children:s.map((e,l)=>(0,t.jsxs)("article",{className:"bcx-card bcx-card--hover bcx-card__inner",style:{gap:"0.75rem"},children:[(0,t.jsx)("div",{style:{color:"var(--warning)"},children:"★".repeat(e.rating||5)}),(0,t.jsx)("p",{style:{margin:0,fontSize:"0.9375rem",lineHeight:1.6},children:e.quote}),(0,t.jsxs)("div",{style:{marginTop:"auto",fontSize:"0.8125rem"},children:[(0,t.jsx)("strong",{children:e.author}),e.role&&(0,t.jsx)("span",{style:{color:"var(--muted-foreground)",marginInlineStart:6},children:e.role})]})]},l))})]})},save:()=>null})})();}
if((!E||E["timeline"]!==false)){(()=>{"use strict";const e=window.wp.blocks,t=window.wp.i18n,s=window.wp.blockEditor,n=window.wp.components,i=window.ReactJSXRuntime,l=JSON.parse('{"UU":"shadcn-blocks/timeline"}');(0,e.registerBlockType)(l.UU,{edit:function({attributes:e,setAttributes:l}){const{items:o}=e,a=(0,s.useBlockProps)({className:"bcx-timeline"}),d=(e,t,s)=>l({items:o.map((n,i)=>i===e?{...n,[t]:s}:n)});return(0,i.jsxs)(i.Fragment,{children:[(0,i.jsx)(s.InspectorControls,{children:(0,i.jsxs)(n.PanelBody,{title:(0,t.__)("Timeline Milestones","shadcn-blocks"),children:[o.map((e,s)=>(0,i.jsxs)("div",{style:{borderBottom:"1px solid #ddd",paddingBottom:10,marginBottom:10},children:[(0,i.jsx)(n.TextControl,{label:(0,t.__)("Date / Label","shadcn-blocks"),value:e.date,onChange:e=>d(s,"date",e)}),(0,i.jsx)(n.TextControl,{label:(0,t.__)("Badge (optional)","shadcn-blocks"),value:e.badge||"",onChange:e=>d(s,"badge",e)}),(0,i.jsx)(n.TextControl,{label:(0,t.__)("Title","shadcn-blocks"),value:e.title,onChange:e=>d(s,"title",e)}),(0,i.jsx)(n.TextareaControl,{label:(0,t.__)("Description","shadcn-blocks"),value:e.description,onChange:e=>d(s,"description",e)}),(0,i.jsx)(n.Button,{isDestructive:!0,variant:"link",onClick:()=>l({items:o.filter((e,t)=>t!==s)}),children:(0,t.__)("Remove","shadcn-blocks")})]},s)),(0,i.jsx)(n.Button,{variant:"secondary",onClick:()=>l({items:[...o,{date:"2027",badge:"Milestone",title:"New Release",description:"Milestone summary."}]}),children:(0,t.__)("Add Milestone","shadcn-blocks")})]})}),(0,i.jsx)("div",{...a,children:o.map((e,t)=>(0,i.jsxs)("div",{className:"bcx-timeline__item bcx-card bcx-card__inner",children:[(0,i.jsx)("span",{className:"bcx-timeline__dot","aria-hidden":"true"}),(0,i.jsxs)("div",{style:{display:"flex",gap:8,alignItems:"center",marginBottom:4},children:[(0,i.jsx)("span",{style:{fontSize:"0.75rem",color:"var(--muted-foreground)"},children:e.date}),e.badge&&(0,i.jsx)("span",{className:"bcx-badge bcx-badge--secondary",children:e.badge})]}),(0,i.jsx)("strong",{style:{display:"block",marginBottom:4},children:e.title}),(0,i.jsx)("p",{style:{margin:0,fontSize:"0.875rem",color:"var(--muted-foreground)"},children:e.description})]},t))})]})},save:()=>null})})();}
if((!E||E["toast"]!==false)){(()=>{"use strict";const o=window.wp.blocks,e=window.wp.i18n,t=window.wp.blockEditor,s=window.wp.components,l=window.ReactJSXRuntime,n=JSON.parse('{"UU":"shadcn-blocks/toast"}');(0,o.registerBlockType)(n.UU,{edit:function({attributes:o,setAttributes:n}){const{triggerLabel:a,title:i,description:c,position:r,durationMs:d,autoShow:b}=o,h=(0,t.useBlockProps)({className:"bcx-toast-wrap"});return(0,l.jsxs)(l.Fragment,{children:[(0,l.jsx)(t.InspectorControls,{children:(0,l.jsxs)(s.PanelBody,{title:(0,e.__)("Toast Settings","shadcn-blocks"),children:[(0,l.jsx)(s.ToggleControl,{label:(0,e.__)("Auto-Show on Page Load","shadcn-blocks"),checked:b,onChange:o=>n({autoShow:o})}),!b&&(0,l.jsx)(s.TextControl,{label:(0,e.__)("Trigger Button Label","shadcn-blocks"),value:a,onChange:o=>n({triggerLabel:o})}),(0,l.jsx)(s.TextControl,{label:(0,e.__)("Toast Title","shadcn-blocks"),value:i,onChange:o=>n({title:o})}),(0,l.jsx)(s.TextControl,{label:(0,e.__)("Toast Description","shadcn-blocks"),value:c,onChange:o=>n({description:o})}),(0,l.jsx)(s.SelectControl,{label:(0,e.__)("Logical Position","shadcn-blocks"),value:r,options:[{label:"Bottom End",value:"bottom-end"},{label:"Bottom Start",value:"bottom-start"},{label:"Top End",value:"top-end"},{label:"Top Start",value:"top-start"}],onChange:o=>n({position:o})}),(0,l.jsx)(s.RangeControl,{label:(0,e.__)("Auto Dismiss (ms)","shadcn-blocks"),value:d,min:1e3,max:15e3,step:500,onChange:o=>n({durationMs:o})})]})}),(0,l.jsx)("div",{...h,children:(0,l.jsxs)("div",{className:"bcx-toast",children:[(0,l.jsxs)("div",{children:[(0,l.jsx)("strong",{style:{display:"block",fontSize:"0.875rem"},children:i}),(0,l.jsx)("span",{style:{fontSize:"0.8125rem",color:"var(--muted-foreground)"},children:c})]}),!b&&(0,l.jsx)("span",{className:"bcx-badge",children:a})]})})]})},save:()=>null})})();}
if((!E||E["toggle-group"]!==false)){(()=>{"use strict";const e=window.wp.blocks,n=window.wp.i18n,l=window.wp.blockEditor,s=window.wp.components,t=window.ReactJSXRuntime,o=JSON.parse('{"UU":"shadcn-blocks/toggle-group"}');(0,e.registerBlockType)(o.UU,{edit:function({attributes:e,setAttributes:o}){const{multi:a,showPanels:c,items:i}=e,d=(0,l.useBlockProps)({className:"bcx-tg-wrap"}),r=(e,n,l)=>o({items:i.map((s,t)=>t===e?{...s,[n]:l}:s)});return(0,t.jsxs)(t.Fragment,{children:[(0,t.jsxs)(l.InspectorControls,{children:[(0,t.jsxs)(s.PanelBody,{title:(0,n.__)("Toggle Group Settings","shadcn-blocks"),children:[(0,t.jsx)(s.ToggleControl,{label:(0,n.__)("Allow Multi-Select","shadcn-blocks"),checked:a,onChange:e=>o({multi:e})}),(0,t.jsx)(s.ToggleControl,{label:(0,n.__)("Show Linked Content Panel","shadcn-blocks"),checked:c,onChange:e=>o({showPanels:e})})]}),(0,t.jsxs)(s.PanelBody,{title:(0,n.__)("Toggle Items","shadcn-blocks"),children:[i.map((e,l)=>(0,t.jsxs)("div",{style:{borderBottom:"1px solid #ddd",paddingBottom:8,marginBottom:8},children:[(0,t.jsx)(s.TextControl,{label:(0,n.__)("Label","shadcn-blocks"),value:e.label,onChange:e=>r(l,"label",e)}),c&&(0,t.jsx)(s.TextareaControl,{label:(0,n.__)("Panel Content","shadcn-blocks"),value:e.content||"",onChange:e=>r(l,"content",e)}),(0,t.jsx)(s.Button,{isDestructive:!0,variant:"link",onClick:()=>o({items:i.filter((e,n)=>n!==l)}),children:(0,n.__)("Remove","shadcn-blocks")})]},l)),(0,t.jsx)(s.Button,{variant:"secondary",onClick:()=>o({items:[...i,{label:"Option",content:"Details."}]}),children:(0,n.__)("Add Option","shadcn-blocks")})]})]}),(0,t.jsxs)("div",{...d,children:[(0,t.jsx)("div",{style:{display:"inline-flex",gap:4,padding:4,background:"var(--muted)",borderRadius:"var(--bcx-radius)",border:"1px solid var(--border)"},children:i.map((e,n)=>(0,t.jsx)("span",{className:"bcx-btn bcx-btn--sm"+(0===n?"":" bcx-btn--outline"),children:e.label},n))}),c&&i[0]&&(0,t.jsx)("div",{className:"bcx-card bcx-card__inner",style:{marginTop:10},children:i[0].content})]})]})},save:()=>null})})();}
if((!E||E["tooltip"]!==false)){(()=>{"use strict";const t=window.wp.blocks,e=window.wp.i18n,l=window.wp.blockEditor,n=window.wp.components,o=window.ReactJSXRuntime,s=JSON.parse('{"UU":"shadcn-blocks/tooltip"}');(0,t.registerBlockType)(s.UU,{edit:function({attributes:t,setAttributes:s}){const{triggerText:a,tooltipText:i,placement:c}=t,r=(0,l.useBlockProps)({className:"bcx-tooltip-wrap"});return(0,o.jsxs)(o.Fragment,{children:[(0,o.jsx)(l.InspectorControls,{children:(0,o.jsxs)(n.PanelBody,{title:(0,e.__)("Tooltip Settings","shadcn-blocks"),children:[(0,o.jsx)(n.TextControl,{label:(0,e.__)("Trigger Label","shadcn-blocks"),value:a,onChange:t=>s({triggerText:t})}),(0,o.jsx)(n.TextControl,{label:(0,e.__)("Tooltip Content","shadcn-blocks"),value:i,onChange:t=>s({tooltipText:t})}),(0,o.jsx)(n.SelectControl,{label:(0,e.__)("Placement","shadcn-blocks"),value:c,options:[{label:"Top",value:"top"},{label:"Bottom",value:"bottom"},{label:"Start (Left in LTR)",value:"start"},{label:"End (Right in LTR)",value:"end"}],onChange:t=>s({placement:t})})]})}),(0,o.jsxs)("div",{...r,children:[(0,o.jsx)("span",{className:"bcx-btn bcx-btn--outline bcx-btn--sm",children:a}),(0,o.jsxs)("span",{style:{marginInlineStart:8,fontSize:"0.75rem",color:"var(--muted-foreground)"},children:["(",i,")"]})]})]})},save:()=>null})})();}
if((!E||E["video-popup"]!==false)){(()=>{"use strict";const e=window.wp.blocks,l=window.wp.i18n,s=window.wp.blockEditor,o=window.wp.components,t=window.ReactJSXRuntime,a=JSON.parse('{"UU":"shadcn-blocks/video-popup"}');(0,e.registerBlockType)(a.UU,{edit:function({attributes:e,setAttributes:a}){const{videoUrl:i,posterUrl:n,aspectRatio:c,title:r}=e,d=(0,s.useBlockProps)({className:"bcx-video-wrap"});return(0,t.jsxs)(t.Fragment,{children:[(0,t.jsx)(s.InspectorControls,{children:(0,t.jsxs)(o.PanelBody,{title:(0,l.__)("Video Popup Settings","shadcn-blocks"),children:[(0,t.jsx)(o.TextControl,{label:(0,l.__)("Video URL (YouTube / Vimeo / MP4)","shadcn-blocks"),value:i,onChange:e=>a({videoUrl:e})}),(0,t.jsx)(o.TextControl,{label:(0,l.__)("Accessible Label / Title","shadcn-blocks"),value:r,onChange:e=>a({title:e})}),(0,t.jsx)(o.SelectControl,{label:(0,l.__)("Aspect Ratio","shadcn-blocks"),value:c,options:[{label:"16:9",value:"16/9"},{label:"4:3",value:"4/3"},{label:"21:9",value:"21/9"}],onChange:e=>a({aspectRatio:e})}),(0,t.jsx)(s.MediaUploadCheck,{children:(0,t.jsx)(s.MediaUpload,{onSelect:e=>a({posterUrl:e.url||""}),allowedTypes:["image"],render:({open:e})=>(0,t.jsxs)("div",{style:{display:"flex",gap:8},children:[(0,t.jsx)(o.Button,{variant:"secondary",onClick:e,children:n?(0,l.__)("Change Poster","shadcn-blocks"):(0,l.__)("Select Poster Image","shadcn-blocks")}),n&&(0,t.jsx)(o.Button,{isDestructive:!0,variant:"link",onClick:()=>a({posterUrl:""}),children:(0,l.__)("Clear","shadcn-blocks")})]})})}),(0,t.jsx)(o.ToggleControl,{label:(0,l.__)("Output VideoObject JSON-LD Schema","shadcn-blocks"),checked:!!e.enableSchema,onChange:e=>a({enableSchema:e})})]})}),(0,t.jsx)("div",{...d,children:(0,t.jsxs)("div",{className:"bcx-video-poster",style:{aspectRatio:c,minHeight:200},children:[n?(0,t.jsx)("img",{src:n,alt:r}):(0,t.jsx)("div",{style:{padding:"4rem 2rem",textAlign:"center",color:"#fafafa"},children:r}),(0,t.jsx)("span",{className:"bcx-video-play","aria-hidden":"true",children:"▶"})]})})]})},save:()=>null})})();}
if(WC&&(!E||E["wc-category-showcase"]!==false)){(function (wp) {
  var el = wp.element.createElement;
  var InspectorControls = wp.blockEditor.InspectorControls;
  var useBlockProps = wp.blockEditor.useBlockProps;
  var PanelBody = wp.components.PanelBody;
  var RangeControl = wp.components.RangeControl;
  var ToggleControl = wp.components.ToggleControl;

  wp.blocks.registerBlockType('shadcn-blocks/wc-category-showcase', {
    edit: function (props) {
      var a = props.attributes;
      var blockProps = useBlockProps({ className: 'bcx-wc-cats-wrap' });
      return el(wp.element.Fragment, null,
        el(InspectorControls, null,
          el(PanelBody, { title: 'Category Query', initialOpen: true },
            el(RangeControl, { label: 'Columns', value: a.columns, min: 1, max: 6, onChange: function (v) { props.setAttributes({ columns: v }); } }),
            el(RangeControl, { label: 'Max Categories', value: a.limit, min: 1, max: 24, onChange: function (v) { props.setAttributes({ limit: v }); } }),
            el(ToggleControl, { label: 'Top-level categories only', checked: !!a.parentOnly, onChange: function (v) { props.setAttributes({ parentOnly: v }); } }),
            el(ToggleControl, { label: 'Hide empty categories', checked: !!a.hideEmpty, onChange: function (v) { props.setAttributes({ hideEmpty: v }); } }),
            el(ToggleControl, { label: 'Show product counts', checked: !!a.showCount, onChange: function (v) { props.setAttributes({ showCount: v }); } })
          )
        ),
        el('div', blockProps,
          el('div', { className: 'bcx-card bcx-card__inner' },
            el('strong', null, 'WC Category Showcase'),
            el('p', { style: { margin: '0.25rem 0 0', opacity: 0.75 } },
              a.columns + ' columns · up to ' + a.limit + ' WooCommerce categories')
          )
        )
      );
    },
    save: function () { return null; }
  });
})(window.wp);}
if(WC&&(!E||E["wc-free-shipping-bar"]!==false)){(function (wp) {
  var el = wp.element.createElement;
  var InspectorControls = wp.blockEditor.InspectorControls;
  var useBlockProps = wp.blockEditor.useBlockProps;
  var PanelBody = wp.components.PanelBody;
  var RangeControl = wp.components.RangeControl;
  var TextControl = wp.components.TextControl;

  wp.blocks.registerBlockType('shadcn-blocks/wc-free-shipping-bar', {
    edit: function (props) {
      var a = props.attributes;
      var blockProps = useBlockProps({ className: 'bcx-wc-ship' });
      return el(wp.element.Fragment, null,
        el(InspectorControls, null,
          el(PanelBody, { title: 'Free Shipping Goal', initialOpen: true },
            el(RangeControl, { label: 'Threshold Amount', value: a.threshold, min: 1, max: 2000, step: 5, onChange: function (v) { props.setAttributes({ threshold: v }); } }),
            el(TextControl, { label: 'Remaining Message ({amount})', value: a.remainingText, onChange: function (v) { props.setAttributes({ remainingText: v }); } }),
            el(TextControl, { label: 'Unlocked Message', value: a.unlockedText, onChange: function (v) { props.setAttributes({ unlockedText: v }); } })
          )
        ),
        el('div', blockProps,
          el('p', { className: 'bcx-wc-ship__text' }, (a.remainingText || '').replace('{amount}', '$35.00')),
          el('div', { className: 'bcx-wc-ship__track' },
            el('div', { className: 'bcx-wc-ship__fill', style: { inlineSize: '65%' } })
          )
        )
      );
    },
    save: function () { return null; }
  });
})(window.wp);}
if(WC&&(!E||E["wc-mini-cart"]!==false)){(function (wp) {
  var el = wp.element.createElement;
  var InspectorControls = wp.blockEditor.InspectorControls;
  var useBlockProps = wp.blockEditor.useBlockProps;
  var PanelBody = wp.components.PanelBody;
  var TextControl = wp.components.TextControl;
  var RangeControl = wp.components.RangeControl;
  var ToggleControl = wp.components.ToggleControl;

  wp.blocks.registerBlockType('shadcn-blocks/wc-mini-cart', {
    edit: function (props) {
      var a = props.attributes;
      var blockProps = useBlockProps({ className: 'bcx-wc-mc' });
      return el(wp.element.Fragment, null,
        el(InspectorControls, null,
          el(PanelBody, { title: 'Mini Cart Settings', initialOpen: true },
            el(TextControl, { label: 'Trigger Label', value: a.label, onChange: function (v) { props.setAttributes({ label: v }); } }),
            el(TextControl, { label: 'Drawer Title', value: a.title, onChange: function (v) { props.setAttributes({ title: v }); } }),
            el(RangeControl, { label: 'Free Shipping Threshold (0 = hide)', value: a.freeShippingThreshold, min: 0, max: 1000, step: 5, onChange: function (v) { props.setAttributes({ freeShippingThreshold: v }); } }),
            el(ToggleControl, { label: 'Auto-open drawer on Add to Cart', checked: !!a.autoOpenOnAdd, onChange: function (v) { props.setAttributes({ autoOpenOnAdd: v }); } })
          )
        ),
        el('div', blockProps,
          el('span', { className: 'bcx-btn bcx-btn--outline bcx-wc-mc__trigger' },
            el('span', null, a.label || 'Cart'),
            el('span', { className: 'bcx-badge bcx-badge--primary' }, '2')
          )
        )
      );
    },
    save: function () { return null; }
  });
})(window.wp);}
if(WC&&(!E||E["wc-product-badges"]!==false)){(function (wp) {
  var el = wp.element.createElement;
  var InspectorControls = wp.blockEditor.InspectorControls;
  var useBlockProps = wp.blockEditor.useBlockProps;
  var PanelBody = wp.components.PanelBody;
  var RangeControl = wp.components.RangeControl;

  wp.blocks.registerBlockType('shadcn-blocks/wc-product-badges', {
    edit: function (props) {
      var a = props.attributes;
      var blockProps = useBlockProps({ className: 'bcx-wc-badges' });
      return el(wp.element.Fragment, null,
        el(InspectorControls, null,
          el(PanelBody, { title: 'Badge Rules', initialOpen: true },
            el(RangeControl, { label: 'New Arrival Window (days)', value: a.newDays, min: 0, max: 90, onChange: function (v) { props.setAttributes({ newDays: v }); } }),
            el(RangeControl, { label: 'Low Stock Threshold', value: a.lowStockThreshold, min: 1, max: 25, onChange: function (v) { props.setAttributes({ lowStockThreshold: v }); } }),
            el(RangeControl, { label: 'Max Badges Displayed', value: a.maxBadges, min: 1, max: 5, onChange: function (v) { props.setAttributes({ maxBadges: v }); } })
          )
        ),
        el('div', blockProps,
          el('span', { className: 'bcx-badge bcx-badge--destructive' }, '-25%'),
          el('span', { className: 'bcx-badge bcx-badge--primary' }, 'New'),
          el('span', { className: 'bcx-badge bcx-badge--secondary' }, 'Only 3 left')
        )
      );
    },
    save: function () { return null; }
  });
})(window.wp);}
if(WC&&(!E||E["wc-product-grid"]!==false)){(function (wp) {
  var el = wp.element.createElement;
  var InspectorControls = wp.blockEditor.InspectorControls;
  var useBlockProps = wp.blockEditor.useBlockProps;
  var PanelBody = wp.components.PanelBody;
  var RangeControl = wp.components.RangeControl;
  var SelectControl = wp.components.SelectControl;
  var TextControl = wp.components.TextControl;
  var ToggleControl = wp.components.ToggleControl;

  wp.blocks.registerBlockType('shadcn-blocks/wc-product-grid', {
    edit: function (props) {
      var a = props.attributes;
      var blockProps = useBlockProps({ className: 'bcx-wc-grid-wrap' });
      return el(wp.element.Fragment, null,
        el(InspectorControls, null,
          el(PanelBody, { title: 'Product Query', initialOpen: true },
            el(SelectControl, {
              label: 'Product Source',
              value: a.source,
              options: [
                { label: 'Newest', value: 'newest' },
                { label: 'Featured', value: 'featured' },
                { label: 'On Sale', value: 'on_sale' },
                { label: 'Best Selling', value: 'best_selling' },
                { label: 'Price: Low to High', value: 'price_asc' }
              ],
              onChange: function (v) { props.setAttributes({ source: v }); }
            }),
            el(TextControl, { label: 'Category Slugs (comma-separated)', value: a.category, onChange: function (v) { props.setAttributes({ category: v }); } }),
            el(RangeControl, { label: 'Columns', value: a.columns, min: 1, max: 6, onChange: function (v) { props.setAttributes({ columns: v }); } }),
            el(RangeControl, { label: 'Products Count', value: a.perPage, min: 1, max: 24, onChange: function (v) { props.setAttributes({ perPage: v }); } }),
            el(ToggleControl, { label: 'Show Dynamic Badges (-XX%, New, Low Stock)', checked: !!a.showBadges, onChange: function (v) { props.setAttributes({ showBadges: v }); } }),
            el(ToggleControl, { label: 'Show Star Ratings', checked: !!a.showRating, onChange: function (v) { props.setAttributes({ showRating: v }); } }),
            el(ToggleControl, { label: 'Show AJAX Add to Cart Button', checked: !!a.showAddToCart, onChange: function (v) { props.setAttributes({ showAddToCart: v }); } }),
            el(ToggleControl, { label: 'Priority Load First Row (LCP)', checked: !!a.isLcp, onChange: function (v) { props.setAttributes({ isLcp: v }); } })
          )
        ),
        el('div', blockProps,
          el('div', { className: 'bcx-card bcx-card__inner' },
            el('strong', null, 'WC Product Grid'),
            el('p', { style: { margin: '0.25rem 0 0', opacity: 0.75 } },
              'Source: ' + a.source + ' · ' + a.columns + ' cols · ' + a.perPage + ' items (Server-rendered WooCommerce query)')
          )
        )
      );
    },
    save: function () { return null; }
  });
})(window.wp);}
})();

if(!window.shadcnBlocksConfig||!window.shadcnBlocksConfig.enabledBlocks||window.shadcnBlocksConfig.enabledBlocks['button-group']!==false){
(function(wp){var el=wp.element.createElement,IC=wp.blockEditor.InspectorControls,ubp=wp.blockEditor.useBlockProps,PB=wp.components.PanelBody,TC=wp.components.TextControl,SC=wp.components.SelectControl,TG=wp.components.ToggleControl,BT=wp.components.Button;wp.blocks.registerBlockType('shadcn-blocks/button-group',{edit:function(p){var a=p.attributes,btns=a.buttons||[],bp=ubp({className:'bcx-btngrp bcx-btngrp--'+(a.align||'start')+' bcx-btngrp--'+(a.size||'md')});function upd(i,k,v){var n=btns.map(function(b,idx){return idx===i?Object.assign({},b,(function(o){o[k]=v;return o;})({})):b;});p.setAttributes({buttons:n});}return el(wp.element.Fragment,null,el(IC,null,el(PB,{title:'Button Group Settings',initialOpen:true},el(SC,{label:'Alignment',value:a.align,options:[{label:'Start',value:'start'},{label:'Center',value:'center'},{label:'End',value:'end'}],onChange:function(v){p.setAttributes({align:v});}}),el(SC,{label:'Size',value:a.size,options:[{label:'Small',value:'sm'},{label:'Medium',value:'md'},{label:'Large',value:'lg'}],onChange:function(v){p.setAttributes({size:v});}}),el(TG,{label:'Show OR Divider (2 buttons)',checked:!!a.showDivider,onChange:function(v){p.setAttributes({showDivider:v});}}),a.showDivider&&el(TC,{label:'Divider Text',value:a.dividerText,onChange:function(v){p.setAttributes({dividerText:v});}}),btns.map(function(b,i){return el('div',{key:i,style:{borderTop:'1px solid #ddd',paddingTop:8,marginTop:8}},el(TC,{label:'Button '+(i+1)+' Label',value:b.label,onChange:function(v){upd(i,'label',v);}}),el(TC,{label:'URL',value:b.url,onChange:function(v){upd(i,'url',v);}}),el(SC,{label:'Variant',value:b.variant,options:['default','secondary','outline','ghost','destructive','link'].map(function(v){return{label:v,value:v};}),onChange:function(v){upd(i,'variant',v);}}),el(TC,{label:'Lucide Icon',value:b.icon||'',onChange:function(v){upd(i,'icon',v);}}));}),el(BT,{variant:'secondary',onClick:function(){p.setAttributes({buttons:btns.concat([{label:'Action',url:'#',variant:'outline',icon:'',newTab:false}])});}},'Add Button'))),el('div',bp,btns.map(function(b,i){return el('span',{key:i,className:'bcx-btngrp__btn bcx-btngrp__btn--'+(b.variant||'default')},b.label);})));},save:function(){return null;}});})(window.wp);
}

if(!window.shadcnBlocksConfig||!window.shadcnBlocksConfig.enabledBlocks||window.shadcnBlocksConfig.enabledBlocks['content-toggle']!==false){
(function(wp){var el=wp.element.createElement,IC=wp.blockEditor.InspectorControls,ubp=wp.blockEditor.useBlockProps,PB=wp.components.PanelBody,TC=wp.components.TextControl,TA=wp.components.TextareaControl,TG=wp.components.ToggleControl;wp.blocks.registerBlockType('shadcn-blocks/content-toggle',{edit:function(p){var a=p.attributes,bp=ubp({className:'bcx-ct'});return el(wp.element.Fragment,null,el(IC,null,el(PB,{title:'Toggle Labels',initialOpen:true},el(TC,{label:'Label A',value:a.labelA,onChange:function(v){p.setAttributes({labelA:v});}}),el(TC,{label:'Label B',value:a.labelB,onChange:function(v){p.setAttributes({labelB:v});}}),el(TC,{label:'Badge B',value:a.badgeB,onChange:function(v){p.setAttributes({badgeB:v});}}),el(TG,{label:'Start on Option B',checked:!!a.defaultB,onChange:function(v){p.setAttributes({defaultB:v});}})),el(PB,{title:'Panel A Content',initialOpen:false},el(TC,{label:'Heading A',value:a.headingA,onChange:function(v){p.setAttributes({headingA:v});}}),el(TA,{label:'Body A',value:a.contentA,onChange:function(v){p.setAttributes({contentA:v});}})),el(PB,{title:'Panel B Content',initialOpen:false},el(TC,{label:'Heading B',value:a.headingB,onChange:function(v){p.setAttributes({headingB:v});}}),el(TA,{label:'Body B',value:a.contentB,onChange:function(v){p.setAttributes({contentB:v});}}))),el('div',bp,el('div',{className:'bcx-ct__bar'},el('span',{className:'bcx-ct__lbl'},a.labelA),el('span',{className:'bcx-ct__badge'},'⇄'),el('span',{className:'bcx-ct__lbl'},a.labelB)),el('div',{className:'bcx-ct__pane'},el('strong',null,a.defaultB?a.headingB:a.headingA),el('p',{className:'bcx-ct__body'},a.defaultB?a.contentB:a.contentA))));},save:function(){return null;}});})(window.wp);
}

if(!window.shadcnBlocksConfig||!window.shadcnBlocksConfig.enabledBlocks||window.shadcnBlocksConfig.enabledBlocks['pros-cons']!==false){
(function(wp){var el=wp.element.createElement,IC=wp.blockEditor.InspectorControls,ubp=wp.blockEditor.useBlockProps,PB=wp.components.PanelBody,TC=wp.components.TextControl,TA=wp.components.TextareaControl,RC=wp.components.RangeControl,TG=wp.components.ToggleControl;wp.blocks.registerBlockType('shadcn-blocks/pros-cons',{edit:function(p){var a=p.attributes,bp=ubp({className:'bcx-pc'});return el(wp.element.Fragment,null,el(IC,null,el(PB,{title:'Pros & Cons Settings',initialOpen:true},el(TC,{label:'Title',value:a.title,onChange:function(v){p.setAttributes({title:v});}}),el(RC,{label:'Score (0-10)',value:a.score,min:0,max:10,step:0.1,onChange:function(v){p.setAttributes({score:v});}}),el(TA,{label:'Pros (one per line)',value:(a.pros||[]).join('\n'),onChange:function(v){p.setAttributes({pros:v.split('\n')});}}),el(TA,{label:'Cons (one per line)',value:(a.cons||[]).join('\n'),onChange:function(v){p.setAttributes({cons:v.split('\n')});}}),el(TA,{label:'Verdict',value:a.verdict,onChange:function(v){p.setAttributes({verdict:v});}}),el(TC,{label:'CTA Label',value:a.ctaLabel,onChange:function(v){p.setAttributes({ctaLabel:v});}}),el(TC,{label:'CTA URL',value:a.ctaUrl,onChange:function(v){p.setAttributes({ctaUrl:v});}}),el(TG,{label:'Output Review JSON-LD',checked:!!a.enableSchema,onChange:function(v){p.setAttributes({enableSchema:v});}}),a.enableSchema&&el(TC,{label:'Reviewed Item Name',value:a.itemName,onChange:function(v){p.setAttributes({itemName:v});}}))),el('div',bp,el('div',{className:'bcx-pc__head'},el('strong',null,a.title),el('span',{className:'bcx-pc__score'},(a.score||0)+'/10')),el('div',{className:'bcx-pc__grid'},el('div',{className:'bcx-pc__col'},el('strong',null,'Pros ('+(a.pros||[]).length+')')),el('div',{className:'bcx-pc__col bcx-pc__col--cons'},el('strong',null,'Cons ('+(a.cons||[]).length+')')))));},save:function(){return null;}});})(window.wp);
}

if(!window.shadcnBlocksConfig||!window.shadcnBlocksConfig.enabledBlocks||window.shadcnBlocksConfig.enabledBlocks['social-links']!==false){
(function(wp){
var el=wp.element.createElement,IC=wp.blockEditor.InspectorControls,ubp=wp.blockEditor.useBlockProps,PB=wp.components.PanelBody,TC=wp.components.TextControl,SC=wp.components.SelectControl,TG=wp.components.ToggleControl,RC=wp.components.RangeControl,BT=wp.components.Button;
var NETS=[
{label:'X (Twitter)',value:'x'},{label:'Telegram',value:'telegram'},{label:'WhatsApp',value:'whatsapp'},{label:'Instagram',value:'instagram'},{label:'LinkedIn',value:'linkedin'},{label:'YouTube',value:'youtube'},{label:'GitHub',value:'github'},{label:'GitLab',value:'gitlab'},{label:'Facebook',value:'facebook'},{label:'TikTok',value:'tiktok'},{label:'Discord',value:'discord'},{label:'Pinterest',value:'pinterest'},{label:'Reddit',value:'reddit'},{label:'Threads',value:'threads'},{label:'Bluesky',value:'bluesky'},{label:'Mastodon',value:'mastodon'},{label:'Snapchat',value:'snapchat'},{label:'Twitch',value:'twitch'},{label:'Spotify',value:'spotify'},{label:'SoundCloud',value:'soundcloud'},{label:'Medium',value:'medium'},{label:'Substack',value:'substack'},{label:'Dribbble',value:'dribbble'},{label:'Behance',value:'behance'},{label:'Slack',value:'slack'},{label:'Signal',value:'signal'},{label:'Viber',value:'viber'},{label:'LINE',value:'line'},{label:'Tumblr',value:'tumblr'},{label:'VK',value:'vk'},{label:'Hacker News',value:'hackernews'},{label:'Vimeo',value:'vimeo'},{label:'RSS Feed',value:'rss'},{label:'Website',value:'website'},{label:'Email',value:'email'},{label:'Phone',value:'phone'},{label:'SMS',value:'sms'},
{label:'Bale (بله)',value:'bale'},{label:'Eitaa (ایتا)',value:'eitaa'},{label:'Aparat (آپارات)',value:'aparat'},{label:'Rubika (روبیکا)',value:'rubika'},{label:'Soroush+ (سروش+)',value:'soroush'},{label:'Gap (گپ)',value:'gap'},{label:'iGap (آی‌گپ)',value:'igap'},{label:'Shad (شاد)',value:'shad'},{label:'Virgool (ویرگول)',value:'virgool'},{label:'Namasha (نماشا)',value:'namasha'},{label:'Tamasha (تماشا)',value:'tamasha'},{label:'Castbox',value:'castbox'},{label:'Shenoto (شنوتو)',value:'shenoto'},{label:'Namlik (ناملیک)',value:'namlik'},{label:'Neshan (نشان)',value:'neshan'},{label:'Balad (بلد)',value:'balad'},{label:'Basalam (باسلام)',value:'basalam'},{label:'Divar (دیوار)',value:'divar'},{label:'Wisgoon (ویسگون)',value:'wisgoon'}
];
wp.blocks.registerBlockType('shadcn-blocks/social-links',{
edit:function(p){
var a=p.attributes,links=a.links||[],bp=ubp({className:'bcx-slinks-wrap'});
function upd(i,k,v){p.setAttributes({links:links.map(function(l,idx){return idx===i?Object.assign({},l,(function(o){o[k]=v;return o;})({})):l;})});}
function rem(i){p.setAttributes({links:links.filter(function(_,idx){return idx!==i;})});}
return el(wp.element.Fragment,null,
el(IC,null,
el(PB,{title:'Social Links Settings',initialOpen:true},
el(TG,{label:'Sync Profiles from Customizer',checked:!!a.useCustomizer,onChange:function(v){p.setAttributes({useCustomizer:v});}}),
el(SC,{label:'Variant',value:a.variant||'outline',options:['outline','solid','ghost','pill','brand'].map(function(v){return{label:v,value:v};}),onChange:function(v){p.setAttributes({variant:v});}}),
el(SC,{label:'Alignment',value:a.align||'start',options:['start','center','end'].map(function(v){return{label:v,value:v};}),onChange:function(v){p.setAttributes({align:v});}}),
el(RC,{label:'Icon Size (px)',value:a.iconSize||18,min:14,max:32,onChange:function(v){p.setAttributes({iconSize:v});}}),
el(TG,{label:'Show Text Labels',checked:!!a.showLabels,onChange:function(v){p.setAttributes({showLabels:v});}}),
el(TG,{label:'Include Google Preferred Sources',checked:!!a.showGooglePreferred,onChange:function(v){p.setAttributes({showGooglePreferred:v});}}),
a.showGooglePreferred&&el(TC,{label:'Google Preferred URL (optional)',value:a.googlePreferredUrl||'',onChange:function(v){p.setAttributes({googlePreferredUrl:v});}}),
a.showGooglePreferred&&el(TC,{label:'Google Preferred Label (optional)',value:a.googlePreferredLabel||'',onChange:function(v){p.setAttributes({googlePreferredLabel:v});}})
),
!a.useCustomizer&&el(PB,{title:'Profiles ('+links.length+')',initialOpen:false},
links.map(function(l,i){
return el('div',{key:i,style:{borderTop:'1px solid #ddd',paddingTop:8,marginTop:8}},
el(SC,{label:'Network',value:l.network||'x',options:NETS,onChange:function(v){upd(i,'network',v);}}),
el(TC,{label:'Label',value:l.label||'',onChange:function(v){upd(i,'label',v);}}),
el(TC,{label:'Profile URL',value:l.url||'',onChange:function(v){upd(i,'url',v);}}),
el(BT,{isDestructive:true,variant:'tertiary',isSmall:true,onClick:function(){rem(i);}},'Remove')
);
}),
el(BT,{variant:'secondary',style:{marginTop:8},onClick:function(){p.setAttributes({links:links.concat([{network:'telegram',label:'Telegram',url:''}])});}},'Add Profile')
)
),
el('div',bp,
el('div',{style:{display:'flex',flexWrap:'wrap',gap:'0.5rem',alignItems:'center'}},
a.useCustomizer
? el('span',{style:{fontSize:'0.85rem',opacity:0.75}},'Social Links synced from Customizer ('+(a.variant||'outline')+')')
: links.map(function(l,i){return el('span',{key:i,style:{display:'inline-flex',alignItems:'center',padding:'0.35rem 0.7rem',border:'1px solid currentColor',borderRadius:'6px',fontSize:'0.85rem'}},l.label||l.network);}),
a.showGooglePreferred&&el('span',{style:{display:'inline-flex',alignItems:'center',padding:'0.35rem 0.75rem',border:'1px solid #4285F4',borderRadius:'999px',fontSize:'0.82rem'}},a.googlePreferredLabel||'Add to Google Preferred Sources')
)
)
);
},
save:function(){return null;}
});
})(window.wp);
}

if(!window.shadcnBlocksConfig||!window.shadcnBlocksConfig.enabledBlocks||window.shadcnBlocksConfig.enabledBlocks['reading-time']!==false){
(function(wp){var el=wp.element.createElement,IC=wp.blockEditor.InspectorControls,ubp=wp.blockEditor.useBlockProps,PB=wp.components.PanelBody,RC=wp.components.RangeControl,TG=wp.components.ToggleControl;wp.blocks.registerBlockType('shadcn-blocks/reading-time',{edit:function(p){var a=p.attributes,bp=ubp({className:'bcx-rmeta'});return el(wp.element.Fragment,null,el(IC,null,el(PB,{title:'Reading Time & Meta',initialOpen:true},el(RC,{label:'Words Per Minute',value:a.wpm,min:100,max:400,step:10,onChange:function(v){p.setAttributes({wpm:v});}}),el(TG,{label:'Show Word Count',checked:!!a.showWords,onChange:function(v){p.setAttributes({showWords:v});}}),el(TG,{label:'Show Date',checked:!!a.showDate,onChange:function(v){p.setAttributes({showDate:v});}}),el(TG,{label:'Use Last Modified Date',checked:!!a.showUpdated,onChange:function(v){p.setAttributes({showUpdated:v});}}),el(TG,{label:'Show Primary Category',checked:!!a.showCategory,onChange:function(v){p.setAttributes({showCategory:v});}}))),el('div',bp,a.showCategory&&el('span',{className:'bcx-rmeta__cat'},'Category'),el('span',{className:'bcx-rmeta__item'},'⏱ 4 min read'),a.showWords&&el('span',{className:'bcx-rmeta__item'},'880 words'),a.showDate&&el('span',{className:'bcx-rmeta__item'},'Today')));},save:function(){return null;}});})(window.wp);
}

if(!window.shadcnBlocksConfig||!window.shadcnBlocksConfig.enabledBlocks||window.shadcnBlocksConfig.enabledBlocks['coupon-card']!==false){
(function(wp){var el=wp.element.createElement,IC=wp.blockEditor.InspectorControls,ubp=wp.blockEditor.useBlockProps,PB=wp.components.PanelBody,TC=wp.components.TextControl,TA=wp.components.TextareaControl;wp.blocks.registerBlockType('shadcn-blocks/coupon-card',{edit:function(p){var a=p.attributes,bp=ubp({className:'bcx-coupon'});return el(wp.element.Fragment,null,el(IC,null,el(PB,{title:'Coupon Settings',initialOpen:true},el(TC,{label:'Discount Badge',value:a.badge,onChange:function(v){p.setAttributes({badge:v});}}),el(TC,{label:'Title',value:a.title,onChange:function(v){p.setAttributes({title:v});}}),el(TA,{label:'Description',value:a.description,onChange:function(v){p.setAttributes({description:v});}}),el(TC,{label:'Promo Code',value:a.code,onChange:function(v){p.setAttributes({code:v});}}),el(TC,{label:'Expiry Text',value:a.expiry,onChange:function(v){p.setAttributes({expiry:v});}}),el(TC,{label:'CTA Label',value:a.ctaLabel,onChange:function(v){p.setAttributes({ctaLabel:v});}}),el(TC,{label:'CTA URL',value:a.ctaUrl,onChange:function(v){p.setAttributes({ctaUrl:v});}}))),el('div',bp,el('div',null,a.badge&&el('span',{className:'bcx-coupon__badge'},a.badge),el('strong',{style:{display:'block'}},a.title),el('p',{className:'bcx-coupon__desc'},a.description)),el('div',{className:'bcx-coupon__side'},el('span',{className:'bcx-coupon__code'},a.code),a.ctaLabel&&el('span',{className:'bcx-coupon__cta'},a.ctaLabel))));},save:function(){return null;}});})(window.wp);
}

if(!window.shadcnBlocksConfig||!window.shadcnBlocksConfig.enabledBlocks||window.shadcnBlocksConfig.enabledBlocks['audio-player']!==false){
(function(wp){var el=wp.element.createElement,IC=wp.blockEditor.InspectorControls,ubp=wp.blockEditor.useBlockProps,PB=wp.components.PanelBody,TC=wp.components.TextControl,TG=wp.components.ToggleControl;wp.blocks.registerBlockType('shadcn-blocks/audio-player',{edit:function(p){var a=p.attributes,bp=ubp({className:'bcx-audio'});return el(wp.element.Fragment,null,el(IC,null,el(PB,{title:'Audio & Podcast Settings',initialOpen:true},el(TC,{label:'Audio File URL (MP3/OGG/WAV)',value:a.audioUrl,onChange:function(v){p.setAttributes({audioUrl:v});}}),el(TC,{label:'Episode Title',value:a.title,onChange:function(v){p.setAttributes({title:v});}}),el(TC,{label:'Show / Speaker Subtitle',value:a.subtitle,onChange:function(v){p.setAttributes({subtitle:v});}}),el(TC,{label:'Badge',value:a.badge,onChange:function(v){p.setAttributes({badge:v});}}),el(TC,{label:'Duration',value:a.duration,onChange:function(v){p.setAttributes({duration:v});}}),el(TC,{label:'Cover Image URL',value:a.coverUrl,onChange:function(v){p.setAttributes({coverUrl:v});}}),el(TG,{label:'Show Download Button',checked:!!a.showDownload,onChange:function(v){p.setAttributes({showDownload:v});}}))),el('div',bp,el('div',null,a.badge&&el('span',{className:'bcx-audio__badge'},a.badge),el('strong',{style:{display:'block',marginTop:4}},a.title),el('p',{className:'bcx-audio__sub'},a.subtitle+(a.duration?' · '+a.duration:'')))));},save:function(){return null;}});})(window.wp);
}

if(!window.shadcnBlocksConfig||!window.shadcnBlocksConfig.enabledBlocks||window.shadcnBlocksConfig.enabledBlocks['changelog']!==false){
(function(wp){var el=wp.element.createElement,IC=wp.blockEditor.InspectorControls,ubp=wp.blockEditor.useBlockProps,PB=wp.components.PanelBody,TC=wp.components.TextControl,TA=wp.components.TextareaControl,BT=wp.components.Button;wp.blocks.registerBlockType('shadcn-blocks/changelog',{edit:function(p){var a=p.attributes,rels=a.releases||[],bp=ubp({className:'bcx-clog'});function upd(i,k,v){p.setAttributes({releases:rels.map(function(r,idx){return idx===i?Object.assign({},r,(function(o){o[k]=v;return o;})({})):r;})});}return el(wp.element.Fragment,null,el(IC,null,el(PB,{title:'Releases',initialOpen:true},rels.map(function(r,i){return el('div',{key:i,style:{borderTop:'1px solid #ddd',paddingTop:8,marginTop:8}},el(TC,{label:'Version',value:r.version,onChange:function(v){upd(i,'version',v);}}),el(TC,{label:'Date',value:r.date,onChange:function(v){upd(i,'date',v);}}),el(TA,{label:'Summary',value:r.summary,onChange:function(v){upd(i,'summary',v);}}));}),el(BT,{variant:'secondary',onClick:function(){p.setAttributes({releases:rels.concat([{version:'v1.3.0',date:'2026-12-24',summary:'',changes:[{type:'added',text:'New feature'}]}])});}},'Add Release'))),el('div',bp,rels.map(function(r,i){return el('div',{key:i,className:'bcx-clog__rel'},el('strong',null,r.version+' — '+r.date),el('p',{className:'bcx-clog__sum'},r.summary));})));},save:function(){return null;}});})(window.wp);
}

if(!window.shadcnBlocksConfig||!window.shadcnBlocksConfig.enabledBlocks||window.shadcnBlocksConfig.enabledBlocks['file-download']!==false){
(function(wp){var el=wp.element.createElement,IC=wp.blockEditor.InspectorControls,ubp=wp.blockEditor.useBlockProps,PB=wp.components.PanelBody,TC=wp.components.TextControl,TA=wp.components.TextareaControl;wp.blocks.registerBlockType('shadcn-blocks/file-download',{edit:function(p){var a=p.attributes,bp=ubp({className:'bcx-fdown'});return el(wp.element.Fragment,null,el(IC,null,el(PB,{title:'File Download Settings',initialOpen:true},el(TC,{label:'Title',value:a.title,onChange:function(v){p.setAttributes({title:v});}}),el(TA,{label:'Description',value:a.description,onChange:function(v){p.setAttributes({description:v});}}),el(TC,{label:'File URL',value:a.fileUrl,onChange:function(v){p.setAttributes({fileUrl:v});}}),el(TC,{label:'File Type (PDF, ZIP, DOCX)',value:a.fileType,onChange:function(v){p.setAttributes({fileType:v});}}),el(TC,{label:'File Size',value:a.fileSize,onChange:function(v){p.setAttributes({fileSize:v});}}),el(TC,{label:'Version',value:a.version,onChange:function(v){p.setAttributes({version:v});}}),el(TC,{label:'Button Label',value:a.buttonLabel,onChange:function(v){p.setAttributes({buttonLabel:v});}}))),el('div',bp,el('div',{className:'bcx-fdown__lead'},el('span',{className:'bcx-fdown__badge'},a.fileType||'FILE'),el('div',null,el('strong',null,a.title),el('p',{className:'bcx-fdown__desc'},a.description))),el('span',{className:'bcx-fdown__btn'},a.buttonLabel||'Download')));},save:function(){return null;}});})(window.wp);
}

if(!window.shadcnBlocksConfig||!window.shadcnBlocksConfig.enabledBlocks||window.shadcnBlocksConfig.enabledBlocks['howto-schema']!==false){
(function(wp){var el=wp.element.createElement,IC=wp.blockEditor.InspectorControls,ubp=wp.blockEditor.useBlockProps,PB=wp.components.PanelBody,TC=wp.components.TextControl,TA=wp.components.TextareaControl,TG=wp.components.ToggleControl,BT=wp.components.Button;wp.blocks.registerBlockType('shadcn-blocks/howto-schema',{edit:function(p){var a=p.attributes,steps=a.steps||[],bp=ubp({className:'bcx-howto'});function upd(i,k,v){p.setAttributes({steps:steps.map(function(s,idx){return idx===i?Object.assign({},s,(function(o){o[k]=v;return o;})({})):s;})});}return el(wp.element.Fragment,null,el(IC,null,el(PB,{title:'How-To Settings',initialOpen:true},el(TC,{label:'Title',value:a.title,onChange:function(v){p.setAttributes({title:v});}}),el(TA,{label:'Description',value:a.description,onChange:function(v){p.setAttributes({description:v});}}),el(TC,{label:'Total Time Label',value:a.totalTime,onChange:function(v){p.setAttributes({totalTime:v});}}),el(TC,{label:'ISO 8601 Duration (e.g. PT15M)',value:a.isoTime,onChange:function(v){p.setAttributes({isoTime:v});}}),el(TC,{label:'Estimated Cost',value:a.estimatedCost,onChange:function(v){p.setAttributes({estimatedCost:v});}}),el(TA,{label:'Supplies (one per line)',value:(a.supplies||[]).join('\n'),onChange:function(v){p.setAttributes({supplies:v.split('\n')});}}),el(TG,{label:'Output HowTo JSON-LD',checked:!!a.enableSchema,onChange:function(v){p.setAttributes({enableSchema:v});}}),steps.map(function(s,i){return el('div',{key:i,style:{borderTop:'1px solid #ddd',paddingTop:8,marginTop:8}},el(TC,{label:'Step '+(i+1)+' Title',value:s.title,onChange:function(v){upd(i,'title',v);}}),el(TA,{label:'Step '+(i+1)+' Instructions',value:s.text,onChange:function(v){upd(i,'text',v);}}));}),el(BT,{variant:'secondary',onClick:function(){p.setAttributes({steps:steps.concat([{title:'Next step',text:''}])});}},'Add Step'))),el('div',bp,el('strong',null,a.title),el('p',{className:'bcx-howto__desc'},steps.length+' steps · '+(a.totalTime||''))));},save:function(){return null;}});})(window.wp);
}

if(!window.shadcnBlocksConfig||!window.shadcnBlocksConfig.enabledBlocks||window.shadcnBlocksConfig.enabledBlocks['post-navigation']!==false){
(function(wp){var el=wp.element.createElement,IC=wp.blockEditor.InspectorControls,ubp=wp.blockEditor.useBlockProps,PB=wp.components.PanelBody,TC=wp.components.TextControl,TG=wp.components.ToggleControl;wp.blocks.registerBlockType('shadcn-blocks/post-navigation',{edit:function(p){var a=p.attributes,bp=ubp({className:'bcx-pnav'});return el(wp.element.Fragment,null,el(IC,null,el(PB,{title:'Post Navigation Settings',initialOpen:true},el(TC,{label:'Previous Label',value:a.prevLabel,onChange:function(v){p.setAttributes({prevLabel:v});}}),el(TC,{label:'Next Label',value:a.nextLabel,onChange:function(v){p.setAttributes({nextLabel:v});}}),el(TG,{label:'Show Featured Thumbnails',checked:!!a.showThumb,onChange:function(v){p.setAttributes({showThumb:v});}}),el(TG,{label:'Stay in Same Category',checked:!!a.inSameTerm,onChange:function(v){p.setAttributes({inSameTerm:v});}}))),el('div',bp,el('div',{className:'bcx-pnav__card'},el('span',{className:'bcx-pnav__eyebrow'},'← '+a.prevLabel)),el('div',{className:'bcx-pnav__card bcx-pnav__card--next'},el('span',{className:'bcx-pnav__eyebrow'},a.nextLabel+' →'))));},save:function(){return null;}});})(window.wp);
}

if(!window.shadcnBlocksConfig||!window.shadcnBlocksConfig.enabledBlocks||window.shadcnBlocksConfig.enabledBlocks['bar-chart']!==false){
(function(wp){var el=wp.element.createElement,IC=wp.blockEditor.InspectorControls,ubp=wp.blockEditor.useBlockProps,PB=wp.components.PanelBody,TC=wp.components.TextControl,RC=wp.components.RangeControl,TG=wp.components.ToggleControl,BT=wp.components.Button;wp.blocks.registerBlockType('shadcn-blocks/bar-chart',{edit:function(p){var a=p.attributes,bars=a.bars||[],bp=ubp({className:'bcx-bchart'});function upd(i,k,v){p.setAttributes({bars:bars.map(function(b,idx){return idx===i?Object.assign({},b,(function(o){o[k]=v;return o;})({})):b;})});}return el(wp.element.Fragment,null,el(IC,null,el(PB,{title:'Bar Chart Settings',initialOpen:true},el(TC,{label:'Title',value:a.title,onChange:function(v){p.setAttributes({title:v});}}),el(TC,{label:'Caption',value:a.caption,onChange:function(v){p.setAttributes({caption:v});}}),el(TC,{label:'Unit Suffix (e.g. KB, %, $)',value:a.unit,onChange:function(v){p.setAttributes({unit:v});}}),el(RC,{label:'Chart Height (px)',value:a.height,min:100,max:420,step:10,onChange:function(v){p.setAttributes({height:v});}}),bars.map(function(b,i){return el('div',{key:i,style:{borderTop:'1px solid #ddd',paddingTop:8,marginTop:8}},el(TC,{label:'Bar '+(i+1)+' Label',value:b.label,onChange:function(v){upd(i,'label',v);}}),el(TC,{label:'Value',type:'number',value:String(b.value),onChange:function(v){upd(i,'value',parseFloat(v)||0);}}),el(TG,{label:'Highlight Bar',checked:!!b.highlight,onChange:function(v){upd(i,'highlight',v);}}));}),el(BT,{variant:'secondary',onClick:function(){p.setAttributes({bars:bars.concat([{label:'Item',value:50,highlight:false}])});}},'Add Bar'))),el('div',bp,el('strong',null,a.title),el('p',{className:'bcx-bchart__cap'},bars.length+' bars · unit: '+(a.unit||'none'))));},save:function(){return null;}});})(window.wp);
}

if(!window.shadcnBlocksConfig||!window.shadcnBlocksConfig.enabledBlocks||window.shadcnBlocksConfig.enabledBlocks['click-to-tweet']!==false){
(function(wp){var el=wp.element.createElement,IC=wp.blockEditor.InspectorControls,ubp=wp.blockEditor.useBlockProps,PB=wp.components.PanelBody,TC=wp.components.TextControl,TA=wp.components.TextareaControl;wp.blocks.registerBlockType('shadcn-blocks/click-to-tweet',{edit:function(p){var a=p.attributes,bp=ubp({className:'bcx-ctt'});return el(wp.element.Fragment,null,el(IC,null,el(PB,{title:'Click to Tweet Settings',initialOpen:true},el(TA,{label:'Shareable Quote',value:a.quote,onChange:function(v){p.setAttributes({quote:v});}}),el(TC,{label:'@via Handle (optional)',value:a.via,onChange:function(v){p.setAttributes({via:v});}}),el(TC,{label:'Button Label',value:a.buttonLabel,onChange:function(v){p.setAttributes({buttonLabel:v});}}))),el('div',bp,el('p',{className:'bcx-ctt__quote'},a.quote),el('div',{className:'bcx-ctt__foot'},a.via&&el('span',{className:'bcx-ctt__via'},'@'+a.via),el('span',{className:'bcx-ctt__btn'},a.buttonLabel||'Post on X'))));},save:function(){return null;}});})(window.wp);
}
(function(wp){if(wp.blocks&&wp.blocks.getBlockType&&wp.blocks.getBlockType('shadcn-blocks/social-share')){wp.blocks.unregisterBlockType('shadcn-blocks/social-share');}})(window.wp);
(function(wp){
var el=wp.element.createElement,IC=wp.blockEditor.InspectorControls,ubp=wp.blockEditor.useBlockProps,PB=wp.components.PanelBody,TC=wp.components.TextControl,SC=wp.components.SelectControl,TG=wp.components.ToggleControl,RC=wp.components.RangeControl,BT=wp.components.Button;
wp.blocks.registerBlockType('shadcn-blocks/social-share',{
edit:function(p){
var a=p.attributes,bp=ubp({className:'bcx-sshare-wrap'});
var nets=(a.networks||'x,telegram,whatsapp,bale,eitaa,linkedin,email').split(',').map(function(s){return s.trim();}).filter(Boolean);
return el(wp.element.Fragment,null,
el(IC,null,
el(PB,{title:'Social Share Settings',initialOpen:true},
el(TC,{label:'Heading Label',value:a.label||'',onChange:function(v){p.setAttributes({label:v});}}),
el(TC,{label:'Networks (comma-separated)',help:'23 shareable: x, telegram, whatsapp, bale, eitaa, rubika, soroush, gap, igap, linkedin, facebook, reddit, pinterest, threads, bluesky, mastodon, hackernews, tumblr, line, vk, viber, sms, email',value:a.networks||'',onChange:function(v){p.setAttributes({networks:v});}}),
el('div',{style:{display:'flex',flexWrap:'wrap',gap:'4px',marginBottom:'12px'}},
el(BT,{variant:'secondary',isSmall:true,onClick:function(){p.setAttributes({networks:'x,linkedin,facebook,whatsapp,telegram,bluesky,threads,email'});}},'Global'),
el(BT,{variant:'secondary',isSmall:true,onClick:function(){p.setAttributes({networks:'telegram,whatsapp,bale,eitaa,rubika,soroush,x,sms,email'});}},'Persian + Global'),
el(BT,{variant:'secondary',isSmall:true,onClick:function(){p.setAttributes({networks:'x,bluesky,mastodon,hackernews,reddit,linkedin,email'});}},'Tech / Creator'),
el(BT,{variant:'secondary',isSmall:true,onClick:function(){p.setAttributes({networks:'x,telegram,whatsapp,bale,eitaa,rubika,soroush,gap,igap,linkedin,facebook,reddit,pinterest,threads,bluesky,mastodon,hackernews,tumblr,line,vk,viber,sms,email'});}},'All')
),
el(SC,{label:'Variant',value:a.variant||'outline',options:['outline','solid','ghost','pill','brand'].map(function(v){return{label:v,value:v};}),onChange:function(v){p.setAttributes({variant:v});}}),
el(SC,{label:'Alignment',value:a.align||'start',options:['start','center','end'].map(function(v){return{label:v,value:v};}),onChange:function(v){p.setAttributes({align:v});}}),
el(RC,{label:'Icon Size (px)',value:a.iconSize||16,min:12,max:28,onChange:function(v){p.setAttributes({iconSize:v});}}),
el(TG,{label:'Show Network Labels',checked:a.showLabels!==false,onChange:function(v){p.setAttributes({showLabels:v});}}),
el(TG,{label:'Include Copy Link Button',checked:!!a.showCopy,onChange:function(v){p.setAttributes({showCopy:v});}}),
el(TG,{label:'Include Native Share (Web Share API)',checked:!!a.showNativeShare,onChange:function(v){p.setAttributes({showNativeShare:v});}}),
el(TG,{label:'Include Print Button',checked:!!a.showPrint,onChange:function(v){p.setAttributes({showPrint:v});}}),
el(TG,{label:'Include Google Preferred Sources',checked:!!a.showGooglePreferred,onChange:function(v){p.setAttributes({showGooglePreferred:v});}}),
a.showGooglePreferred&&el(TC,{label:'Google Preferred URL (optional)',value:a.googlePreferredUrl||'',onChange:function(v){p.setAttributes({googlePreferredUrl:v});}}),
a.showGooglePreferred&&el(TC,{label:'Google Preferred Label (optional)',value:a.googlePreferredLabel||'',onChange:function(v){p.setAttributes({googlePreferredLabel:v});}})
)
),
el('div',bp,
a.label&&el('span',{style:{fontSize:'0.875rem',fontWeight:500}},a.label),
nets.map(function(n,i){return el('span',{key:i,className:'bcx-btn bcx-btn--outline bcx-btn--sm'},n);}),
a.showCopy&&el('span',{className:'bcx-btn bcx-btn--secondary bcx-btn--sm'},'Copy Link'),
a.showNativeShare&&el('span',{className:'bcx-btn bcx-btn--outline bcx-btn--sm'},'Share…'),
a.showPrint&&el('span',{className:'bcx-btn bcx-btn--ghost bcx-btn--sm'},'Print'),
a.showGooglePreferred&&el('span',{className:'bcx-btn bcx-btn--outline bcx-btn--sm'},a.googlePreferredLabel||'Google Preferred')
)
);
},
save:function(){return null;}
});
})(window.wp);
(function(wp){
var el=wp.element.createElement,IC=wp.blockEditor.InspectorControls,ubp=wp.blockEditor.useBlockProps,PB=wp.components.PanelBody,TC=wp.components.TextControl,SC=wp.components.SelectControl,TG=wp.components.ToggleControl,BT=wp.components.Button;
var BADGES=[
{label:'eNamad (اینماد)',value:'enamad'},
{label:'Samandehi (ساماندهی)',value:'samandehi'},
{label:'ZarinPal (زرین‌پال)',value:'zarinpal'},
{label:'Torob (ترب)',value:'torob'},
{label:'Emalls (ایمالز)',value:'emalls'},
{label:'Digikala (دیجی‌کالا)',value:'digikala'},
{label:'Snapp! Pay (اسنپ‌پی)',value:'snapppay'},
{label:'Shaparak (شاپرک)',value:'shaparak'},
{label:'Zibal (زیبال)',value:'zibal'},
{label:'IDPay (آیدی‌پی)',value:'idpay'},
{label:'Ecunion (اتحادیه کشوری)',value:'ecunion'}
];
wp.blocks.registerBlockType('shadcn-blocks/trust-badges',{
edit:function(p){
var a=p.attributes,badges=a.badges||[],bp=ubp({className:'bcx-tbadges-wrap'});
function upd(i,k,v){p.setAttributes({badges:badges.map(function(b,idx){return idx===i?Object.assign({},b,(function(o){o[k]=v;return o;})({})):b;})});}
function rem(i){p.setAttributes({badges:badges.filter(function(_,idx){return idx!==i;})});}
return el(wp.element.Fragment,null,
el(IC,null,
el(PB,{title:'Trust Badges Settings',initialOpen:true},
el(TG,{label:'Sync Badges from Customizer',checked:!!a.useCustomizer,onChange:function(v){p.setAttributes({useCustomizer:v});}}),
el(SC,{label:'Layout',value:a.layout||'cards',options:[{label:'Cards',value:'cards'},{label:'Compact',value:'compact'},{label:'Inline',value:'inline'}],onChange:function(v){p.setAttributes({layout:v});}}),
el(SC,{label:'Alignment',value:a.align||'start',options:['start','center','end'].map(function(v){return{label:v,value:v};}),onChange:function(v){p.setAttributes({align:v});}}),
el(TG,{label:'Grayscale Until Hover',checked:!!a.grayscale,onChange:function(v){p.setAttributes({grayscale:v});}}),
el(TG,{label:'Show Subtitle',checked:a.showSub!==false,onChange:function(v){p.setAttributes({showSub:v});}}),
el(TG,{label:'Include Google Preferred Sources',checked:!!a.showGooglePreferred,onChange:function(v){p.setAttributes({showGooglePreferred:v});}})
),
!a.useCustomizer&&el(PB,{title:'Custom Badges ('+badges.length+')',initialOpen:false},
badges.map(function(b,i){
return el('div',{key:i,style:{borderTop:'1px solid #ddd',paddingTop:8,marginTop:8}},
el(SC,{label:'Badge Type',value:b.badge||'enamad',options:BADGES,onChange:function(v){upd(i,'badge',v);}}),
el(TC,{label:'Verification URL',value:b.url||'',onChange:function(v){upd(i,'url',v);}}),
el(TC,{label:'Official Seal Image URL (lazy-loaded)',value:b.image||'',onChange:function(v){upd(i,'image',v);}}),
el(TC,{label:'Custom Label (optional)',value:b.label||'',onChange:function(v){upd(i,'label',v);}}),
el(TC,{label:'Subtitle (optional)',value:b.sub||'',onChange:function(v){upd(i,'sub',v);}}),
el(BT,{isDestructive:true,variant:'tertiary',isSmall:true,onClick:function(){rem(i);}},'Remove')
);
}),
el(BT,{variant:'secondary',style:{marginTop:8},onClick:function(){p.setAttributes({badges:badges.concat([{badge:'torob',label:'',sub:'',url:'',image:''}])});}},'Add Badge')
)
),
el('div',bp,
el('div',{style:{display:'flex',flexWrap:'wrap',gap:'0.75rem',alignItems:'center'}},
a.useCustomizer
? el('span',{style:{fontSize:'0.85rem',opacity:0.75}},'Trust Badges synced from Customizer ('+(a.layout||'cards')+')')
: badges.map(function(b,i){return el('span',{key:i,style:{display:'inline-flex',flexDirection:'column',padding:'0.5rem 0.75rem',border:'1px solid currentColor',borderRadius:'8px',fontSize:'0.82rem'}},b.label||b.badge);}),
a.showGooglePreferred&&el('span',{style:{display:'inline-flex',alignItems:'center',padding:'0.35rem 0.75rem',border:'1px solid #4285F4',borderRadius:'999px',fontSize:'0.82rem'}},'Add to Google Preferred Sources')
)
)
);
},
save:function(){return null;}
});
})(window.wp);
if((!E||E["html-sitemap"]!==false)){(function(wp){var el=wp.element.createElement,IC=wp.blockEditor.InspectorControls,ubp=wp.blockEditor.useBlockProps,PB=wp.components.PanelBody,TG=wp.components.ToggleControl,RC=wp.components.RangeControl;wp.blocks.registerBlockType('shadcn-blocks/html-sitemap',{edit:function(p){var a=p.attributes,bp=ubp({className:'bcx-html-sitemap'});return el(wp.element.Fragment,null,el(IC,null,el(PB,{title:'HTML Sitemap',initialOpen:true},el(TG,{label:'Show Pages',checked:a.showPages!==false,onChange:function(v){p.setAttributes({showPages:v});}}),el(TG,{label:'Show Categories',checked:a.showCategories!==false,onChange:function(v){p.setAttributes({showCategories:v});}}),el(TG,{label:'Show Posts',checked:a.showPosts!==false,onChange:function(v){p.setAttributes({showPosts:v});}}),el(RC,{label:'Max Posts',value:a.maxPosts||50,min:1,max:200,onChange:function(v){p.setAttributes({maxPosts:v});}}))),el('nav',bp,el('strong',null,'HTML Sitemap'),el('p',{style:{margin:'0.5rem 0 0',opacity:0.75}},'Pages, categories, and recent posts render on the frontend.')));},save:function(){return null;}});})(window.wp);}
(function(wp){var el=wp.element.createElement,IC=wp.blockEditor.InspectorControls,ubp=wp.blockEditor.useBlockProps,PB=wp.components.PanelBody,TC=wp.components.TextControl,SC=wp.components.SelectControl,TG=wp.components.ToggleControl,BT=wp.components.Button;wp.blocks.registerBlockType('shadcn-blocks/item',{edit:function(p){var a=p.attributes,items=a.items||[],bp=ubp({className:'bcx-item-group bcx-item-group--'+(a.variant||'outline')+(a.divided?' bcx-item-group--divided':'')});function upd(i,k,v){p.setAttributes({items:items.map(function(it,idx){return idx===i?Object.assign({},it,(function(o){o[k]=v;return o;})({})):it;})});}return el(wp.element.Fragment,null,el(IC,null,el(PB,{title:'Item Group Settings',initialOpen:true},el(SC,{label:'Variant',value:a.variant||'outline',options:[{label:'Outline',value:'outline'},{label:'Default',value:'default'},{label:'Muted',value:'muted'}],onChange:function(v){p.setAttributes({variant:v});}}),el(SC,{label:'Size',value:a.size||'md',options:[{label:'Default',value:'md'},{label:'Compact (sm)',value:'sm'}],onChange:function(v){p.setAttributes({size:v});}}),el(TG,{label:'Grouped Divided Container',checked:!!a.divided,onChange:function(v){p.setAttributes({divided:v});}}),items.map(function(it,i){return el('div',{key:i,style:{borderTop:'1px solid #ddd',paddingTop:8,marginTop:8}},el(TC,{label:'Item '+(i+1)+' Title',value:it.title||'',onChange:function(v){upd(i,'title',v);}}),el(TC,{label:'Description',value:it.description||'',onChange:function(v){upd(i,'description',v);}}),el(TC,{label:'Icon slug',value:it.icon||'',onChange:function(v){upd(i,'icon',v);}}),el(TC,{label:'Badge',value:it.badge||'',onChange:function(v){upd(i,'badge',v);}}),el(TC,{label:'Action Label',value:it.actionLabel||'',onChange:function(v){upd(i,'actionLabel',v);}}),el(TC,{label:'Link URL',value:it.url||'',onChange:function(v){upd(i,'url',v);}}),el(BT,{isDestructive:true,variant:'link',onClick:function(){p.setAttributes({items:items.filter(function(_,idx){return idx!==i;})});}},'Remove'));}),el(BT,{variant:'secondary',onClick:function(){p.setAttributes({items:items.concat([{icon:'layers',avatarUrl:'',title:'New Item',description:'Supporting description text.',badge:'',actionLabel:'Open',url:'#'}])});}},'Add Item'))),el('div',bp,items.map(function(it,i){return el('div',{key:i,className:'bcx-item'},el('div',{className:'bcx-item__content'},el('div',{className:'bcx-item__title-row'},el('strong',{className:'bcx-item__title'},it.title),it.badge?el('span',{className:'bcx-badge bcx-badge--secondary'},it.badge):null),it.description?el('p',{className:'bcx-item__desc'},it.description):null),it.actionLabel?el('span',{className:'bcx-btn bcx-btn--outline bcx-btn--sm'},it.actionLabel):null);})));},save:function(){return null;}});})(window.wp);
(function(wp){var el=wp.element.createElement,IC=wp.blockEditor.InspectorControls,ubp=wp.blockEditor.useBlockProps,IB=wp.blockEditor.InnerBlocks,PB=wp.components.PanelBody,TC=wp.components.TextControl,SC=wp.components.SelectControl,RC=wp.components.RangeControl,TG=wp.components.ToggleControl;wp.blocks.registerBlockType('shadcn-blocks/scroll-area',{edit:function(p){var a=p.attributes,bp=ubp({className:'bcx-scroll-area bcx-scroll-area--'+(a.orientation||'vertical')+(a.bordered?' bcx-scroll-area--bordered':''),style:{maxHeight:(a.maxHeight||320)+'px'}});return el(wp.element.Fragment,null,el(IC,null,el(PB,{title:'Scroll Area Settings',initialOpen:true},el(SC,{label:'Orientation',value:a.orientation||'vertical',options:[{label:'Vertical',value:'vertical'},{label:'Horizontal',value:'horizontal'}],onChange:function(v){p.setAttributes({orientation:v});}}),a.orientation!=='horizontal'?el(RC,{label:'Max Height (px)',value:a.maxHeight||320,min:120,max:900,step:20,onChange:function(v){p.setAttributes({maxHeight:v});}}):null,el(TG,{label:'Bordered Card Surface',checked:!!a.bordered,onChange:function(v){p.setAttributes({bordered:v});}}),el(TG,{label:'Scroll Edge Fade Mask',checked:!!a.edgeFade,onChange:function(v){p.setAttributes({edgeFade:v});}}),el(TC,{label:'Accessible Region Label',value:a.label||'Scrollable content',onChange:function(v){p.setAttributes({label:v});}}))),el('div',bp,el(IB,{template:[['core/paragraph',{placeholder:'Add scrollable content blocks here...'}]]})));},save:function(){return el(IB.Content,null);}});})(window.wp);
(function(wp){var el=wp.element.createElement,IC=wp.blockEditor.InspectorControls,ubp=wp.blockEditor.useBlockProps,PB=wp.components.PanelBody,TC=wp.components.TextControl,SC=wp.components.SelectControl,TG=wp.components.ToggleControl,BT=wp.components.Button;wp.blocks.registerBlockType('shadcn-blocks/sidebar',{edit:function(p){var a=p.attributes,groups=a.groups||[],bp=ubp({className:'bcx-sidebar'});function updGroup(gi,k,v){p.setAttributes({groups:groups.map(function(g,i){return i===gi?Object.assign({},g,(function(o){o[k]=v;return o;})({})):g;})});}return el(wp.element.Fragment,null,el(IC,null,el(PB,{title:'Sidebar Settings',initialOpen:true},el(TC,{label:'Title',value:a.title||'',onChange:function(v){p.setAttributes({title:v});}}),el(SC,{label:'Mobile Drawer Side',value:a.side||'start',options:[{label:'Inline Start',value:'start'},{label:'Inline End',value:'end'}],onChange:function(v){p.setAttributes({side:v});}}),el(TG,{label:'Collapsible Rail',checked:!!a.collapsible,onChange:function(v){p.setAttributes({collapsible:v});}}),el(TG,{label:'Sticky on Scroll',checked:!!a.sticky,onChange:function(v){p.setAttributes({sticky:v});}}),el(TC,{label:'Mobile Trigger Label',value:a.mobileLabel||'Menu',onChange:function(v){p.setAttributes({mobileLabel:v});}})),el(PB,{title:'Navigation Groups',initialOpen:false},groups.map(function(g,gi){return el('div',{key:gi,style:{borderTop:'1px solid #ddd',paddingTop:8,marginTop:8}},el(TC,{label:'Group '+(gi+1)+' Heading',value:g.heading||'',onChange:function(v){updGroup(gi,'heading',v);}}),el(BT,{variant:'secondary',isSmall:true,onClick:function(){updGroup(gi,'links',(g.links||[]).concat([{label:'New Link',url:'#',badge:'',active:false}]));}},'Add Link'));}),el(BT,{variant:'secondary',onClick:function(){p.setAttributes({groups:groups.concat([{heading:'New Section',open:true,links:[{label:'Overview',url:'#',badge:'',active:false}]}])});}},'Add Group'))),el('div',bp,el('div',{className:'bcx-sidebar__rail'},el('div',{className:'bcx-sidebar__head'},el('strong',{className:'bcx-sidebar__title'},a.title||'Sidebar')),groups.map(function(g,gi){return el('div',{key:gi,className:'bcx-sidebar__group'},el('div',{className:'bcx-sidebar__group-label'},g.heading),el('ul',{className:'bcx-sidebar__list'},(g.links||[]).map(function(l,li){return el('li',{key:li},el('span',{className:'bcx-sidebar__link'+(l.active?' is-active':'')},l.label));})));}))));},save:function(){return null;}});})(window.wp);
(function(wp){var el=wp.element.createElement,IC=wp.blockEditor.InspectorControls,ubp=wp.blockEditor.useBlockProps,PB=wp.components.PanelBody,TC=wp.components.TextControl,SC=wp.components.SelectControl,BT=wp.components.Button;wp.blocks.registerBlockType('shadcn-blocks/navigation-menu',{edit:function(p){var a=p.attributes,items=a.items||[],bp=ubp({className:'bcx-navmenu bcx-navmenu--'+(a.align||'start')});function upd(i,k,v){p.setAttributes({items:items.map(function(it,idx){return idx===i?Object.assign({},it,(function(o){o[k]=v;return o;})({})):it;})});}return el(wp.element.Fragment,null,el(IC,null,el(PB,{title:'Navigation Menu Settings',initialOpen:true},el(SC,{label:'Alignment',value:a.align||'start',options:[{label:'Start',value:'start'},{label:'Center',value:'center'},{label:'End',value:'end'}],onChange:function(v){p.setAttributes({align:v});}}),el(TC,{label:'ARIA Label',value:a.ariaLabel||'Main navigation',onChange:function(v){p.setAttributes({ariaLabel:v});}}),items.map(function(it,i){return el('div',{key:i,style:{borderTop:'1px solid #ddd',paddingTop:8,marginTop:8}},el(TC,{label:'Item '+(i+1)+' Label',value:it.label||'',onChange:function(v){upd(i,'label',v);}}),el(TC,{label:'Direct URL (if no submenu)',value:it.url||'',onChange:function(v){upd(i,'url',v);}}),el(BT,{variant:'secondary',isSmall:true,onClick:function(){upd(i,'children',(it.children||[]).concat([{title:'Sub Link',description:'Short description.',url:'#'}]));}},'Add Submenu Link'));}),el(BT,{variant:'secondary',onClick:function(){p.setAttributes({items:items.concat([{label:'New Menu',url:'#',children:[]}])});}},'Add Top Item'))),el('nav',bp,el('ul',{className:'bcx-navmenu__list'},items.map(function(it,i){return el('li',{key:i,className:'bcx-navmenu__item'},el('span',{className:'bcx-navmenu__trigger'},it.label,it.children&&it.children.length?el('span',{className:'bcx-navmenu__caret'},' ▾'):null));}))));},save:function(){return null;}});})(window.wp);
(function(wp){var el=wp.element.createElement,IC=wp.blockEditor.InspectorControls,ubp=wp.blockEditor.useBlockProps,PB=wp.components.PanelBody,TC=wp.components.TextControl,SC=wp.components.SelectControl,TG=wp.components.ToggleControl,BT=wp.components.Button;wp.blocks.registerBlockType('shadcn-blocks/questionnaire',{edit:function(p){var a=p.attributes,steps=a.steps||[],bp=ubp({className:'bcx-card bcx-card__inner bcx-quest'});function upd(i,k,v){p.setAttributes({steps:steps.map(function(s,idx){return idx===i?Object.assign({},s,(function(o){o[k]=v;return o;})({})):s;})});}return el(wp.element.Fragment,null,el(IC,null,el(PB,{title:'Questionnaire Settings',initialOpen:true},el(TC,{label:'Form ID',value:a.formId||'questionnaire-1',onChange:function(v){p.setAttributes({formId:v});}}),el(TC,{label:'Submit Label',value:a.submitLabel||'Finish & Submit',onChange:function(v){p.setAttributes({submitLabel:v});}}),el(TC,{label:'Success Message',value:a.successMessage||'',onChange:function(v){p.setAttributes({successMessage:v});}}),el(TG,{label:'Show Progress Bar',checked:a.showProgress!==false,onChange:function(v){p.setAttributes({showProgress:v});}})),el(PB,{title:'Questions ('+steps.length+')',initialOpen:false},steps.map(function(s,i){return el('div',{key:i,style:{borderTop:'1px solid #ddd',paddingTop:8,marginTop:8}},el(TC,{label:'Step '+(i+1)+' Title',value:s.title||'',onChange:function(v){upd(i,'title',v);}}),el(TC,{label:'Description',value:s.description||'',onChange:function(v){upd(i,'description',v);}}),el(SC,{label:'Answer Type',value:s.type||'single',options:[{label:'Single Choice',value:'single'},{label:'Multiple Choice',value:'multi'},{label:'Freeform Text',value:'text'}],onChange:function(v){upd(i,'type',v);}}),s.type!=='text'?el(TC,{label:'Options (comma-separated)',value:s.options||'',onChange:function(v){upd(i,'options',v);}}):el(TC,{label:'Placeholder',value:s.placeholder||'',onChange:function(v){upd(i,'placeholder',v);}}),el(TG,{label:'Skippable',checked:!!s.skippable,onChange:function(v){upd(i,'skippable',v);}}),el(BT,{isDestructive:true,variant:'link',onClick:function(){p.setAttributes({steps:steps.filter(function(_,idx){return idx!==i;})});}},'Remove Step'));}),el(BT,{variant:'secondary',onClick:function(){p.setAttributes({steps:steps.concat([{name:'q_'+(steps.length+1),title:'New Question',description:'',type:'single',options:'Option A, Option B',skippable:false}])});}},'Add Question'))),el('div',bp,el('span',{className:'bcx-quest__counter'},'Question 1 of '+steps.length),steps[0]?el('div',null,el('h3',{className:'bcx-quest__title'},steps[0].title),el('p',{className:'bcx-quest__desc'},steps[0].description)):null));},save:function(){return null;}});})(window.wp);
(function(wp){var el=wp.element.createElement,IC=wp.blockEditor.InspectorControls,ubp=wp.blockEditor.useBlockProps,PB=wp.components.PanelBody,TC=wp.components.TextControl,SC=wp.components.SelectControl,TG=wp.components.ToggleControl,BT=wp.components.Button;wp.blocks.registerBlockType('shadcn-blocks/calendar',{edit:function(p){var a=p.attributes,events=a.events||[],bp=ubp({className:'bcx-card bcx-cal'});function upd(i,k,v){p.setAttributes({events:events.map(function(ev,idx){return idx===i?Object.assign({},ev,(function(o){o[k]=v;return o;})({})):ev;})});}return el(wp.element.Fragment,null,el(IC,null,el(PB,{title:'Calendar Settings',initialOpen:true},el(TC,{label:'Initial Month (YYYY-MM, blank = current)',value:a.initialMonth||'',onChange:function(v){p.setAttributes({initialMonth:v});}}),el(SC,{label:'Week Starts On',value:String(a.weekStartsOn||0),options:[{label:'Sunday',value:'0'},{label:'Monday',value:'1'}],onChange:function(v){p.setAttributes({weekStartsOn:parseInt(v,10)||0});}}),el(TG,{label:'Interactive Month Navigation',checked:a.interactive!==false,onChange:function(v){p.setAttributes({interactive:v});}})),el(PB,{title:'Event Markers ('+events.length+')',initialOpen:false},events.map(function(ev,i){return el('div',{key:i,style:{borderTop:'1px solid #ddd',paddingTop:8,marginTop:8}},el(TC,{label:'Date (YYYY-MM-DD)',value:ev.date||'',onChange:function(v){upd(i,'date',v);}}),el(TC,{label:'Title',value:ev.title||'',onChange:function(v){upd(i,'title',v);}}),el(TC,{label:'URL (optional)',value:ev.url||'',onChange:function(v){upd(i,'url',v);}}),el(BT,{isDestructive:true,variant:'link',onClick:function(){p.setAttributes({events:events.filter(function(_,idx){return idx!==i;})});}},'Remove'));}),el(BT,{variant:'secondary',onClick:function(){p.setAttributes({events:events.concat([{date:'2027-01-20',title:'New Event',url:''}])});}},'Add Event'))),el('div',bp,el('div',{className:'bcx-cal__head'},el('strong',{className:'bcx-cal__label'},a.initialMonth||'Current Month Calendar')),el('p',{style:{fontSize:'0.8rem',color:'var(--muted-foreground)',margin:0}},events.length+' event marker(s) configured')));},save:function(){return null;}});})(window.wp);
( function ( wp ) {
'use strict';
var el = wp.element.createElement;
var registerBlockType = wp.blocks.registerBlockType;
var useBlockProps = wp.blockEditor.useBlockProps;
var InspectorControls = wp.blockEditor.InspectorControls;
var PanelBody = wp.components.PanelBody;
var SelectControl = wp.components.SelectControl;
var TextControl = wp.components.TextControl;
var ToggleControl = wp.components.ToggleControl;
var RangeControl = wp.components.RangeControl;
var Button = wp.components.Button;
var __ = wp.i18n.__;
registerBlockType( 'shadcn-blocks/chart', {
edit: function ( props ) {
var attrs = props.attributes;
var setAttributes = props.setAttributes;
var data = Array.isArray( attrs.data ) ? attrs.data : [];
function updateRow( index, key, val ) {
var next = data.map( function ( item, i ) {
if ( i !== index ) {
return item;
}
var copy = Object.assign( {}, item );
copy[ key ] = key === 'label' ? val : Number( val || 0 );
return copy;
} );
setAttributes( { data: next } );
}
function addRow() {
setAttributes( {
data: data.concat( [ { label: 'Item ' + ( data.length + 1 ), value: 100, value2: 60 } ] )
} );
}
function removeRow( index ) {
setAttributes( {
data: data.filter( function ( _, i ) { return i !== index; } )
} );
}
var maxVal = Math.max.apply( null, data.map( function ( d ) { return Math.max( Number( d.value ) || 0, Number( d.value2 ) || 0 ); } ).concat( [ 1 ] ) );
return el(
wp.element.Fragment,
null,
el(
InspectorControls,
null,
el(
PanelBody,
{ title: __( 'Chart Settings', 'shadcn-blocks' ), initialOpen: true },
el( SelectControl, {
label: __( 'Chart Type', 'shadcn-blocks' ),
value: attrs.chartType,
options: [
{ label: __( 'Bar', 'shadcn-blocks' ), value: 'bar' },
{ label: __( 'Line', 'shadcn-blocks' ), value: 'line' },
{ label: __( 'Area', 'shadcn-blocks' ), value: 'area' },
{ label: __( 'Donut', 'shadcn-blocks' ), value: 'donut' }
],
onChange: function ( v ) { setAttributes( { chartType: v } ); }
} ),
el( TextControl, {
label: __( 'Title', 'shadcn-blocks' ),
value: attrs.title,
onChange: function ( v ) { setAttributes( { title: v } ); }
} ),
el( TextControl, {
label: __( 'Description', 'shadcn-blocks' ),
value: attrs.description,
onChange: function ( v ) { setAttributes( { description: v } ); }
} ),
el( TextControl, {
label: __( 'Unit (e.g. $, %, k)', 'shadcn-blocks' ),
value: attrs.unit,
onChange: function ( v ) { setAttributes( { unit: v } ); }
} ),
el( SelectControl, {
label: __( 'Unit Position', 'shadcn-blocks' ),
value: attrs.unitPosition,
options: [
{ label: __( 'Suffix (100%)', 'shadcn-blocks' ), value: 'suffix' },
{ label: __( 'Prefix ($100)', 'shadcn-blocks' ), value: 'prefix' }
],
onChange: function ( v ) { setAttributes( { unitPosition: v } ); }
} ),
el( TextControl, {
label: __( 'Series 1 Label', 'shadcn-blocks' ),
value: attrs.series1Label,
onChange: function ( v ) { setAttributes( { series1Label: v } ); }
} ),
attrs.chartType !== 'donut' && el( TextControl, {
label: __( 'Series 2 Label (optional)', 'shadcn-blocks' ),
value: attrs.series2Label,
onChange: function ( v ) { setAttributes( { series2Label: v } ); }
} ),
el( RangeControl, {
label: __( 'Height (px)', 'shadcn-blocks' ),
value: attrs.height,
min: 180,
max: 480,
onChange: function ( v ) { setAttributes( { height: v } ); }
} ),
el( ToggleControl, {
label: __( 'Show Legend', 'shadcn-blocks' ),
checked: !! attrs.showLegend,
onChange: function ( v ) { setAttributes( { showLegend: v } ); }
} ),
attrs.chartType !== 'donut' && el( ToggleControl, {
label: __( 'Show Gridlines', 'shadcn-blocks' ),
checked: !! attrs.showGrid,
onChange: function ( v ) { setAttributes( { showGrid: v } ); }
} ),
attrs.chartType !== 'donut' && el( ToggleControl, {
label: __( 'Show Value Labels', 'shadcn-blocks' ),
checked: !! attrs.showValues,
onChange: function ( v ) { setAttributes( { showValues: v } ); }
} )
),
el(
PanelBody,
{ title: __( 'Data Points', 'shadcn-blocks' ), initialOpen: false },
data.map( function ( item, i ) {
return el(
'div',
{ key: i, style: { paddingBottom: '12px', marginBottom: '12px', borderBottom: '1px solid #e5e7eb' } },
el( TextControl, {
label: __( 'Label', 'shadcn-blocks' ),
value: item.label || '',
onChange: function ( v ) { updateRow( i, 'label', v ); }
} ),
el( TextControl, {
label: __( 'Value', 'shadcn-blocks' ),
type: 'number',
value: item.value,
onChange: function ( v ) { updateRow( i, 'value', v ); }
} ),
attrs.series2Label && attrs.chartType !== 'donut' && el( TextControl, {
label: __( 'Value 2', 'shadcn-blocks' ),
type: 'number',
value: item.value2,
onChange: function ( v ) { updateRow( i, 'value2', v ); }
} ),
el( Button, { isDestructive: true, isSmall: true, onClick: function () { removeRow( i ); } }, __( 'Remove', 'shadcn-blocks' ) )
);
} ),
el( Button, { variant: 'secondary', onClick: addRow }, __( 'Add Data Point', 'shadcn-blocks' ) )
)
),
el(
'div',
useBlockProps( { className: 'bcx-chart' } ),
el( 'div', { className: 'bcx-chart__header' },
attrs.title && el( 'div', { className: 'bcx-chart__title' }, attrs.title ),
attrs.description && el( 'div', { className: 'bcx-chart__desc' }, attrs.description )
),
el(
'div',
{ style: { display: 'flex', alignItems: 'flex-end', gap: '8px', height: '140px', padding: '12px 0' } },
data.map( function ( d, i ) {
var pct = Math.max( 6, Math.round( ( ( Number( d.value ) || 0 ) / maxVal ) * 100 ) );
return el(
'div',
{ key: i, style: { flex: 1, display: 'flex', flexDirection: 'column', alignItems: 'center', gap: '6px', height: '100%', justifyContent: 'flex-end' } },
el( 'div', { style: { width: '100%', maxWidth: '36px', height: pct + '%', background: 'var(--chart-1, #e76e50)', borderRadius: '4px 4px 0 0' } } ),
el( 'span', { style: { fontSize: '11px', color: 'var(--muted-foreground)' } }, d.label )
);
} )
),
el( 'div', { style: { fontSize: '12px', color: 'var(--muted-foreground)' } },
__( 'Type: ', 'shadcn-blocks' ) + attrs.chartType.toUpperCase() + ' · ' + data.length + ' ' + __( 'points', 'shadcn-blocks' )
)
)
);
},
save: function () { return null; }
} );
} )( window.wp );
( function ( wp ) {
'use strict';
var el = wp.element.createElement;
var registerBlockType = wp.blocks.registerBlockType;
var useBlockProps = wp.blockEditor.useBlockProps;
var InspectorControls = wp.blockEditor.InspectorControls;
var PanelBody = wp.components.PanelBody;
var SelectControl = wp.components.SelectControl;
var TextControl = wp.components.TextControl;
var ToggleControl = wp.components.ToggleControl;
var Button = wp.components.Button;
var __ = wp.i18n.__;
registerBlockType( 'shadcn-blocks/combobox', {
edit: function ( props ) {
var attrs = props.attributes;
var setAttributes = props.setAttributes;
var items = Array.isArray( attrs.items ) ? attrs.items : [];
function updateItem( index, key, val ) {
setAttributes( {
items: items.map( function ( item, i ) {
if ( i !== index ) { return item; }
var copy = Object.assign( {}, item );
copy[ key ] = val;
return copy;
} )
} );
}
return el(
wp.element.Fragment,
null,
el(
InspectorControls,
null,
el(
PanelBody,
{ title: __( 'Combobox Settings', 'shadcn-blocks' ), initialOpen: true },
el( TextControl, {
label: __( 'Label', 'shadcn-blocks' ),
value: attrs.label,
onChange: function ( v ) { setAttributes( { label: v } ); }
} ),
el( TextControl, {
label: __( 'Placeholder', 'shadcn-blocks' ),
value: attrs.placeholder,
onChange: function ( v ) { setAttributes( { placeholder: v } ); }
} ),
el( TextControl, {
label: __( 'Search Placeholder', 'shadcn-blocks' ),
value: attrs.searchPlaceholder,
onChange: function ( v ) { setAttributes( { searchPlaceholder: v } ); }
} ),
el( TextControl, {
label: __( 'Empty State Text', 'shadcn-blocks' ),
value: attrs.emptyText,
onChange: function ( v ) { setAttributes( { emptyText: v } ); }
} ),
el( SelectControl, {
label: __( 'Options Source', 'shadcn-blocks' ),
value: attrs.source,
options: [
{ label: __( 'Custom Items', 'shadcn-blocks' ), value: 'custom' },
{ label: __( 'Post Categories', 'shadcn-blocks' ), value: 'category' },
{ label: __( 'Post Tags', 'shadcn-blocks' ), value: 'post_tag' }
],
onChange: function ( v ) { setAttributes( { source: v } ); }
} ),
el( ToggleControl, {
label: __( 'Navigate to URL on select', 'shadcn-blocks' ),
checked: !! attrs.navigateOnSelect,
onChange: function ( v ) { setAttributes( { navigateOnSelect: v } ); }
} ),
el( TextControl, {
label: __( 'Hidden Input Name (optional)', 'shadcn-blocks' ),
value: attrs.fieldName,
onChange: function ( v ) { setAttributes( { fieldName: v } ); }
} )
),
attrs.source === 'custom' && el(
PanelBody,
{ title: __( 'Custom Options', 'shadcn-blocks' ), initialOpen: false },
items.map( function ( item, i ) {
return el(
'div',
{ key: i, style: { paddingBottom: '12px', marginBottom: '12px', borderBottom: '1px solid #e5e7eb' } },
el( TextControl, {
label: __( 'Label', 'shadcn-blocks' ),
value: item.label || '',
onChange: function ( v ) { updateItem( i, 'label', v ); }
} ),
el( TextControl, {
label: __( 'Value', 'shadcn-blocks' ),
value: item.value || '',
onChange: function ( v ) { updateItem( i, 'value', v ); }
} ),
el( TextControl, {
label: __( 'URL (optional)', 'shadcn-blocks' ),
value: item.url || '',
onChange: function ( v ) { updateItem( i, 'url', v ); }
} ),
el( Button, {
isDestructive: true,
isSmall: true,
onClick: function () {
setAttributes( { items: items.filter( function ( _, idx ) { return idx !== i; } ) } );
}
}, __( 'Remove', 'shadcn-blocks' ) )
);
} ),
el( Button, {
variant: 'secondary',
onClick: function () {
setAttributes( { items: items.concat( [ { label: 'Option ' + ( items.length + 1 ), value: 'option-' + ( items.length + 1 ), url: '' } ] ) } );
}
}, __( 'Add Option', 'shadcn-blocks' ) )
)
),
el(
'div',
useBlockProps( { className: 'bcx-combobox' } ),
attrs.label && el( 'span', { className: 'bcx-combobox__label' }, attrs.label ),
el(
'div',
{ className: 'bcx-combobox__trigger' },
el( 'span', { className: 'bcx-combobox__value' }, attrs.placeholder ),
el( 'span', { style: { opacity: 0.55 } }, '↕' )
)
)
);
},
save: function () { return null; }
} );
} )( window.wp );
( function ( wp ) {
'use strict';
var el = wp.element.createElement;
var registerBlockType = wp.blocks.registerBlockType;
var useBlockProps = wp.blockEditor.useBlockProps;
var InspectorControls = wp.blockEditor.InspectorControls;
var PanelBody = wp.components.PanelBody;
var SelectControl = wp.components.SelectControl;
var TextControl = wp.components.TextControl;
var __ = wp.i18n.__;
registerBlockType( 'shadcn-blocks/date-picker', {
edit: function ( props ) {
var attrs = props.attributes;
var setAttributes = props.setAttributes;
return el(
wp.element.Fragment,
null,
el(
InspectorControls,
null,
el(
PanelBody,
{ title: __( 'Date Picker Settings', 'shadcn-blocks' ), initialOpen: true },
el( TextControl, {
label: __( 'Label', 'shadcn-blocks' ),
value: attrs.label,
onChange: function ( v ) { setAttributes( { label: v } ); }
} ),
el( TextControl, {
label: __( 'Placeholder', 'shadcn-blocks' ),
value: attrs.placeholder,
onChange: function ( v ) { setAttributes( { placeholder: v } ); }
} ),
el( SelectControl, {
label: __( 'Selection Mode', 'shadcn-blocks' ),
value: attrs.mode,
options: [
{ label: __( 'Single Date', 'shadcn-blocks' ), value: 'single' },
{ label: __( 'Date Range', 'shadcn-blocks' ), value: 'range' }
],
onChange: function ( v ) { setAttributes( { mode: v } ); }
} ),
el( TextControl, {
label: __( 'Form Field Name', 'shadcn-blocks' ),
value: attrs.fieldName,
onChange: function ( v ) { setAttributes( { fieldName: v } ); }
} ),
el( TextControl, {
label: __( 'Default Value (YYYY-MM-DD)', 'shadcn-blocks' ),
value: attrs.defaultValue,
onChange: function ( v ) { setAttributes( { defaultValue: v } ); }
} ),
el( TextControl, {
label: __( 'Minimum Date (YYYY-MM-DD)', 'shadcn-blocks' ),
value: attrs.minDate,
onChange: function ( v ) { setAttributes( { minDate: v } ); }
} ),
el( TextControl, {
label: __( 'Maximum Date (YYYY-MM-DD)', 'shadcn-blocks' ),
value: attrs.maxDate,
onChange: function ( v ) { setAttributes( { maxDate: v } ); }
} ),
el( SelectControl, {
label: __( 'Week Starts On', 'shadcn-blocks' ),
value: String( attrs.weekStartsOn || 0 ),
options: [
{ label: __( 'Sunday', 'shadcn-blocks' ), value: '0' },
{ label: __( 'Monday', 'shadcn-blocks' ), value: '1' },
{ label: __( 'Saturday', 'shadcn-blocks' ), value: '6' }
],
onChange: function ( v ) { setAttributes( { weekStartsOn: Number( v ) } ); }
} ),
el( TextControl, {
label: __( 'Helper Text', 'shadcn-blocks' ),
value: attrs.helperText,
onChange: function ( v ) { setAttributes( { helperText: v } ); }
} )
)
),
el(
'div',
useBlockProps( { className: 'bcx-datepicker' } ),
attrs.label && el( 'span', { className: 'bcx-datepicker__label' }, attrs.label ),
el(
'div',
{ className: 'bcx-datepicker__trigger' },
el( 'span', { style: { opacity: 0.6 } }, '📅' ),
el( 'span', { className: 'bcx-datepicker__display' + ( attrs.defaultValue ? '' : ' is-placeholder' ) }, attrs.defaultValue || attrs.placeholder )
),
attrs.helperText && el( 'p', { className: 'bcx-field-desc' }, attrs.helperText )
)
);
},
save: function () { return null; }
} );
} )( window.wp );
( function ( wp ) {
'use strict';
var el = wp.element.createElement;
var registerBlockType = wp.blocks.registerBlockType;
var useBlockProps = wp.blockEditor.useBlockProps;
var InspectorControls = wp.blockEditor.InspectorControls;
var PanelBody = wp.components.PanelBody;
var SelectControl = wp.components.SelectControl;
var TextControl = wp.components.TextControl;
var ToggleControl = wp.components.ToggleControl;
var __ = wp.i18n.__;
registerBlockType( 'shadcn-blocks/range-slider', {
edit: function ( props ) {
var attrs = props.attributes;
var setAttributes = props.setAttributes;
var min = Number( attrs.min || 0 );
var max = Math.max( min + 1, Number( attrs.max || 100 ) );
var v1 = Math.max( min, Math.min( max, Number( attrs.value || 0 ) ) );
var v2 = Math.max( v1, Math.min( max, Number( attrs.valueMax || max ) ) );
var startPct = attrs.mode === 'range' ? ( ( v1 - min ) / ( max - min ) ) * 100 : 0;
var endPct = attrs.mode === 'range' ? ( ( v2 - min ) / ( max - min ) ) * 100 : ( ( v1 - min ) / ( max - min ) ) * 100;
return el(
wp.element.Fragment,
null,
el(
InspectorControls,
null,
el(
PanelBody,
{ title: __( 'Slider Settings', 'shadcn-blocks' ), initialOpen: true },
el( TextControl, { label: __( 'Label', 'shadcn-blocks' ), value: attrs.label, onChange: function ( v ) { setAttributes( { label: v } ); } } ),
el( TextControl, { label: __( 'Description', 'shadcn-blocks' ), value: attrs.description, onChange: function ( v ) { setAttributes( { description: v } ); } } ),
el( SelectControl, {
label: __( 'Mode', 'shadcn-blocks' ),
value: attrs.mode,
options: [
{ label: __( 'Single Value', 'shadcn-blocks' ), value: 'single' },
{ label: __( 'Dual Range (Min / Max)', 'shadcn-blocks' ), value: 'range' }
],
onChange: function ( v ) { setAttributes( { mode: v } ); }
} ),
el( TextControl, { label: __( 'Min', 'shadcn-blocks' ), type: 'number', value: attrs.min, onChange: function ( v ) { setAttributes( { min: Number( v ) } ); } } ),
el( TextControl, { label: __( 'Max', 'shadcn-blocks' ), type: 'number', value: attrs.max, onChange: function ( v ) { setAttributes( { max: Number( v ) } ); } } ),
el( TextControl, { label: __( 'Step', 'shadcn-blocks' ), type: 'number', value: attrs.step, onChange: function ( v ) { setAttributes( { step: Number( v ) || 1 } ); } } ),
el( TextControl, { label: __( 'Default Value', 'shadcn-blocks' ), type: 'number', value: attrs.value, onChange: function ( v ) { setAttributes( { value: Number( v ) } ); } } ),
attrs.mode === 'range' && el( TextControl, { label: __( 'Default Max Value', 'shadcn-blocks' ), type: 'number', value: attrs.valueMax, onChange: function ( v ) { setAttributes( { valueMax: Number( v ) } ); } } ),
el( TextControl, { label: __( 'Prefix (e.g. $)', 'shadcn-blocks' ), value: attrs.prefix, onChange: function ( v ) { setAttributes( { prefix: v } ); } } ),
el( TextControl, { label: __( 'Suffix (e.g. %, km)', 'shadcn-blocks' ), value: attrs.suffix, onChange: function ( v ) { setAttributes( { suffix: v } ); } } ),
el( ToggleControl, {
label: __( 'WooCommerce Price Filter Mode', 'shadcn-blocks' ),
help: __( 'Submits ?min_price & ?max_price to filter WooCommerce shop archives.', 'shadcn-blocks' ),
checked: !! attrs.wcPriceFilter,
onChange: function ( v ) { setAttributes( { wcPriceFilter: v, mode: v ? 'range' : attrs.mode } ); }
} )
)
),
el(
'div',
useBlockProps( { className: 'bcx-rslider', style: { '--bcx-rs-start': startPct + '%', '--bcx-rs-end': endPct + '%' } } ),
el( 'div', { className: 'bcx-rslider__header' },
el( 'span', { className: 'bcx-rslider__label' }, attrs.label ),
el( 'span', { className: 'bcx-rslider__output' },
attrs.mode === 'range'
? ( attrs.prefix + v1 + attrs.suffix + ' – ' + attrs.prefix + v2 + attrs.suffix )
: ( attrs.prefix + v1 + attrs.suffix )
)
),
el( 'div', { className: 'bcx-rslider__track-wrap' },
el( 'div', { className: 'bcx-rslider__track' },
el( 'div', { className: 'bcx-rslider__fill' } )
)
)
)
);
},
save: function () { return null; }
} );
} )( window.wp );
( function ( wp ) {
'use strict';
var el = wp.element.createElement;
var registerBlockType = wp.blocks.registerBlockType;
var useBlockProps = wp.blockEditor.useBlockProps;
var InspectorControls = wp.blockEditor.InspectorControls;
var PanelBody = wp.components.PanelBody;
var SelectControl = wp.components.SelectControl;
var TextControl = wp.components.TextControl;
var ToggleControl = wp.components.ToggleControl;
var __ = wp.i18n.__;
registerBlockType( 'shadcn-blocks/spinner', {
edit: function ( props ) {
var attrs = props.attributes;
var setAttributes = props.setAttributes;
return el(
wp.element.Fragment,
null,
el(
InspectorControls,
null,
el(
PanelBody,
{ title: __( 'Spinner Settings', 'shadcn-blocks' ), initialOpen: true },
el( SelectControl, {
label: __( 'Size', 'shadcn-blocks' ),
value: attrs.size,
options: [
{ label: 'SM', value: 'sm' },
{ label: 'MD', value: 'md' },
{ label: 'LG', value: 'lg' },
{ label: 'XL', value: 'xl' }
],
onChange: function ( v ) { setAttributes( { size: v } ); }
} ),
el( SelectControl, {
label: __( 'Variant', 'shadcn-blocks' ),
value: attrs.variant,
options: [
{ label: __( 'Inline', 'shadcn-blocks' ), value: 'inline' },
{ label: __( 'Badge Pill', 'shadcn-blocks' ), value: 'badge' },
{ label: __( 'Card', 'shadcn-blocks' ), value: 'card' }
],
onChange: function ( v ) { setAttributes( { variant: v } ); }
} ),
el( SelectControl, {
label: __( 'Alignment', 'shadcn-blocks' ),
value: attrs.align,
options: [
{ label: __( 'Start', 'shadcn-blocks' ), value: 'start' },
{ label: __( 'Center', 'shadcn-blocks' ), value: 'center' },
{ label: __( 'End', 'shadcn-blocks' ), value: 'end' }
],
onChange: function ( v ) { setAttributes( { align: v } ); }
} ),
el( ToggleControl, {
label: __( 'Show Label', 'shadcn-blocks' ),
checked: !! attrs.showLabel,
onChange: function ( v ) { setAttributes( { showLabel: v } ); }
} ),
el( TextControl, {
label: __( 'Label / Screen Reader Text', 'shadcn-blocks' ),
value: attrs.label,
onChange: function ( v ) { setAttributes( { label: v } ); }
} )
)
),
el(
'div',
useBlockProps( { className: 'bcx-spinner-block bcx-spinner-block--' + attrs.variant + ' bcx-spinner-block--align-' + attrs.align } ),
el( 'span', { className: 'bcx-spinner-block__inner' },
el( 'span', { className: 'bcx-spinner' } ),
attrs.showLabel && attrs.label && el( 'span', { className: 'bcx-spinner-block__label' }, attrs.label )
)
)
);
},
save: function () { return null; }
} );
} )( window.wp );
( function ( wp ) {
'use strict';
var el = wp.element.createElement;
var registerBlockType = wp.blocks.registerBlockType;
var useBlockProps = wp.blockEditor.useBlockProps;
var InnerBlocks = wp.blockEditor.InnerBlocks;
var InspectorControls = wp.blockEditor.InspectorControls;
var PanelBody = wp.components.PanelBody;
var SelectControl = wp.components.SelectControl;
var TextControl = wp.components.TextControl;
var __ = wp.i18n.__;
registerBlockType( 'shadcn-blocks/popover', {
edit: function ( props ) {
var attrs = props.attributes;
var setAttributes = props.setAttributes;
return el(
wp.element.Fragment,
null,
el(
InspectorControls,
null,
el(
PanelBody,
{ title: __( 'Popover Settings', 'shadcn-blocks' ), initialOpen: true },
el( TextControl, { label: __( 'Trigger Label', 'shadcn-blocks' ), value: attrs.triggerLabel, onChange: function ( v ) { setAttributes( { triggerLabel: v } ); } } ),
el( SelectControl, {
label: __( 'Trigger Style', 'shadcn-blocks' ),
value: attrs.triggerVariant,
options: [
{ label: __( 'Outline', 'shadcn-blocks' ), value: 'outline' },
{ label: __( 'Primary', 'shadcn-blocks' ), value: 'default' },
{ label: __( 'Secondary', 'shadcn-blocks' ), value: 'secondary' },
{ label: __( 'Ghost', 'shadcn-blocks' ), value: 'ghost' }
],
onChange: function ( v ) { setAttributes( { triggerVariant: v } ); }
} ),
el( TextControl, { label: __( 'Header Title', 'shadcn-blocks' ), value: attrs.title, onChange: function ( v ) { setAttributes( { title: v } ); } } ),
el( TextControl, { label: __( 'Header Description', 'shadcn-blocks' ), value: attrs.description, onChange: function ( v ) { setAttributes( { description: v } ); } } ),
el( SelectControl, {
label: __( 'Placement Side', 'shadcn-blocks' ),
value: attrs.side,
options: [
{ label: __( 'Bottom', 'shadcn-blocks' ), value: 'bottom' },
{ label: __( 'Top', 'shadcn-blocks' ), value: 'top' },
{ label: __( 'Inline Start', 'shadcn-blocks' ), value: 'start' },
{ label: __( 'Inline End', 'shadcn-blocks' ), value: 'end' }
],
onChange: function ( v ) { setAttributes( { side: v } ); }
} ),
el( SelectControl, {
label: __( 'Alignment', 'shadcn-blocks' ),
value: attrs.align,
options: [
{ label: __( 'Start', 'shadcn-blocks' ), value: 'start' },
{ label: __( 'Center', 'shadcn-blocks' ), value: 'center' },
{ label: __( 'End', 'shadcn-blocks' ), value: 'end' }
],
onChange: function ( v ) { setAttributes( { align: v } ); }
} ),
el( TextControl, { label: __( 'Panel Width (e.g. 20rem)', 'shadcn-blocks' ), value: attrs.width, onChange: function ( v ) { setAttributes( { width: v } ); } } )
)
),
el(
'div',
useBlockProps( { className: 'bcx-popover', style: { display: 'block' } } ),
el( 'span', { className: 'bcx-btn bcx-btn--outline bcx-btn--sm', style: { marginBottom: '0.5rem' } }, attrs.triggerLabel ),
el(
'div',
{ style: { border: '1px solid var(--border)', borderRadius: '0.75rem', padding: '0.875rem', background: 'var(--card)', maxWidth: attrs.width || '20rem' } },
attrs.title && el( 'div', { className: 'bcx-popover__title' }, attrs.title ),
attrs.description && el( 'p', { className: 'bcx-popover__desc', style: { marginBottom: '0.5rem' } }, attrs.description ),
el( InnerBlocks, { templateLock: false } )
)
)
);
},
save: function () {
return wp.element.createElement( wp.blockEditor.InnerBlocks.Content );
}
} );
} )( window.wp );

(function () {
	var wp = window.wp || {};
	if (!wp.blocks || !wp.element || !wp.blockEditor || !wp.components) return;
	var el = wp.element.createElement;
	var __ = wp.i18n ? wp.i18n.__ : function (s) { return s; };
	var useBlockProps = wp.blockEditor.useBlockProps;
	var InnerBlocks = wp.blockEditor.InnerBlocks;
	var InspectorControls = wp.blockEditor.InspectorControls;
	var PanelBody = wp.components.PanelBody;
	var TextControl = wp.components.TextControl;
	var ToggleControl = wp.components.ToggleControl;
	var SelectControl = wp.components.SelectControl;

	wp.blocks.registerBlockType('shadcn-blocks/collapsible', {
		edit: function (props) {
			var a = props.attributes;
			var set = props.setAttributes;
			return el(
				wp.element.Fragment,
				null,
				el(
					InspectorControls,
					null,
					el(
						PanelBody,
						{ title: __('Collapsible Settings', 'shadcn-blocks'), initialOpen: true },
						el(TextControl, {
							label: __('Trigger Title', 'shadcn-blocks'),
							value: a.title || '',
							onChange: function (v) { set({ title: v }); },
						}),
						el(TextControl, {
							label: __('Optional Badge', 'shadcn-blocks'),
							value: a.badge || '',
							onChange: function (v) { set({ badge: v }); },
						}),
						el(SelectControl, {
							label: __('Variant', 'shadcn-blocks'),
							value: a.variant || 'card',
							options: [
								{ label: __('Card', 'shadcn-blocks'), value: 'card' },
								{ label: __('Bordered', 'shadcn-blocks'), value: 'bordered' },
								{ label: __('Ghost', 'shadcn-blocks'), value: 'ghost' },
							],
							onChange: function (v) { set({ variant: v }); },
						}),
						el(ToggleControl, {
							label: __('Open by Default', 'shadcn-blocks'),
							checked: !!a.defaultOpen,
							onChange: function (v) { set({ defaultOpen: v }); },
						})
					)
				),
				el(
					'div',
					useBlockProps({ className: 'bcx-collapsible bcx-collapsible--' + (a.variant || 'card') }),
					el(
						'div',
						{ className: 'bcx-collapsible__trigger' },
						el('span', { className: 'bcx-collapsible__title-wrap' },
							el('strong', null, a.title || __('Show additional options', 'shadcn-blocks')),
							a.badge ? el('span', { className: 'bcx-badge bcx-badge--secondary' }, a.badge) : null
						),
						el('span', { className: 'bcx-collapsible__chevron' }, '⌄')
					),
					el(
						'div',
						{ className: 'bcx-collapsible__content' },
						el(InnerBlocks, { template: [['core/paragraph', { placeholder: __('Add collapsible content (shipping details, coupon code, specs)...', 'shadcn-blocks') }]] })
					)
				)
			);
		},
		save: function () {
			return el(InnerBlocks.Content);
		},
	});
})();

(function () {
	var wp = window.wp || {};
	if (!wp.hooks || !wp.compose || !wp.element || !wp.blockEditor || !wp.components) return;
	var el = wp.element.createElement;
	var __ = wp.i18n ? wp.i18n.__ : function (s) { return s; };
	wp.hooks.addFilter('blocks.registerBlockType', 'shadcn-blocks/extend-direction-attr', function (settings) {
		if (!settings || !settings.attributes || settings.attributes.bcxDirection) return settings;
		return Object.assign({}, settings, {
			attributes: Object.assign({}, settings.attributes, {
				bcxDirection: { type: 'string', default: 'inherit' }
			})
		});
	});
	var withDirControl = wp.compose.createHigherOrderComponent(function (BlockEdit) {
		return function (props) {
			var a = props.attributes || {};
			return el(
				wp.element.Fragment,
				null,
				el(BlockEdit, props),
				props.isSelected ? el(
					wp.blockEditor.InspectorControls,
					null,
					el(
						wp.components.PanelBody,
						{ title: __('Text Direction (LTR / RTL)', 'shadcn-blocks'), initialOpen: false },
						el(wp.components.SelectControl, {
							label: __('Block Direction', 'shadcn-blocks'),
							value: a.bcxDirection || 'inherit',
							options: [
								{ label: __('Inherit Page Direction', 'shadcn-blocks'), value: 'inherit' },
								{ label: __('Left to Right (LTR)', 'shadcn-blocks'), value: 'ltr' },
								{ label: __('Right to Left (RTL)', 'shadcn-blocks'), value: 'rtl' }
							],
							onChange: function (val) { props.setAttributes({ bcxDirection: val }); }
						})
					)
				) : null
			);
		};
	}, 'withShadcnDirectionControl');
	wp.hooks.addFilter('editor.BlockEdit', 'shadcn-blocks/with-direction-control', withDirControl);
	var withDirPreview = wp.compose.createHigherOrderComponent(function (BlockListBlock) {
		return function (props) {
			var dir = props.attributes && props.attributes.bcxDirection;
			if (dir !== 'ltr' && dir !== 'rtl') return el(BlockListBlock, props);
			var wpProps = Object.assign({}, props.wrapperProps || {}, { dir: dir });
			wpProps.className = [wpProps.className || '', 'bcx-dir-' + dir].filter(Boolean).join(' ');
			return el(BlockListBlock, Object.assign({}, props, { wrapperProps: wpProps }));
		};
	}, 'withShadcnDirectionPreview');
	wp.hooks.addFilter('editor.BlockListBlock', 'shadcn-blocks/with-direction-preview', withDirPreview);
})();
