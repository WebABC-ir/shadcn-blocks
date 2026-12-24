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
