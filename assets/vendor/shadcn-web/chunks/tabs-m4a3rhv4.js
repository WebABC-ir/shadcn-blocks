var e=typeof HTMLElement<"u"?HTMLElement:class{};function Do(o){let t=o.trim();if(!t)return"";if(/^data:image\/(?:png|jpe?g|gif|webp|avif|bmp|x-icon);/i.test(t))return t;try{let i=typeof window<"u"&&window.location?.origin?window.location.origin:"https://example.invalid",n=new URL(t,i);if(n.protocol==="https:"||n.protocol==="http:"||n.protocol==="blob:")return t}catch{}return""}
export{e,Do};
