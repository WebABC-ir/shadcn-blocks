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
