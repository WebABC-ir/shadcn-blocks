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
