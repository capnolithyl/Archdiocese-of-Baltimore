import assert from 'node:assert/strict';
import {readFileSync} from 'node:fs';
const read=p=>readFileSync(p,'utf8');
const category=read('theme/taxonomy-balt_policy_category.php');
const single=read('theme/single-balt_policy.php');
const sidebar=read('theme/template-parts/components/policy-sidebar.php');
assert.ok(category.includes('balt_policy_navigation')&&category.includes('balt-policy-star'));
assert.ok(single.includes('the_content()')&&sidebar.includes('aria-current="page"')&&single.includes('balt_policy_resources')&&single.includes("'heading_tag' => 'p'"));
assert.equal(JSON.parse(read('theme/acf-json/group_balt_policy_category.json')).location[0][0].value,'balt_policy_category');
assert.equal(JSON.parse(read('theme/acf-json/group_balt_policy_details.json')).fields[0].max,0);
for(const p of ['theme/style.css','theme/style-editor.css']){
 const css=read(p);
 for(const token of ['balt-policy-page','balt-policy-group','balt-policy-document__body','300px','280px'])assert.ok(css.includes(token),p+' missing '+token);
}
for (const token of ['grid-cols-1','sm:grid-cols-2','desktop:grid-cols-3','gap-x-12']) assert.ok(category.includes(token), token);
for (const token of ['300px_minmax(0,1fr)','minmax(0,1fr)_300px','policy-resources:border-s']) assert.ok(single.includes(token), token);
console.log('Policy category and single layout schema and compiled CSS passed');

const {runInNewContext}=await import('node:vm');
const make=(text)=>({textContent:text,hidden:false,closest(){return this.group??null;}});
const parent=make('★ 100 Governance'), child=make('101 Budgeting'), other=make('200 Ethics');
const group={hidden:false,querySelector:s=>s.includes('folder-label')?null:parent,querySelectorAll:()=>[child]};
const group2={hidden:false,querySelector:s=>s.includes('folder-label')?null:other,querySelectorAll:()=>[]};
parent.group=child.group=group;other.group=group2;
const input={value:'',addEventListener(_,cb){this.update=cb;}};
const control={hidden:true,querySelector:()=>input},empty={hidden:true},status={dataset:{countTemplate:'%1$s of %2$s policies shown.'}};
const root={hasAttribute:()=>false,querySelector:s=>({'[data-policy-search]':control,'[data-policy-empty]':empty,'[data-policy-status]':status})[s],querySelectorAll:s=>s==='[data-policy-item]'?[parent,child,other]:[group,group2]};
runInNewContext(read('theme/assets/js/policy-filter.js'),{document:{readyState:'complete',querySelectorAll:()=>[root]}});
assert.equal(control.hidden,false);
input.value='budgeting';input.update();assert.equal(group.hidden,false);assert.equal(parent.hidden,false);assert.equal(child.hidden,false);assert.equal(group2.hidden,true);assert.equal(status.textContent,'2 of 3 policies shown.');
input.value='governance';input.update();assert.equal(child.hidden,false);
input.value='none';input.update();assert.equal(empty.hidden,false);
input.value='';input.update();assert.equal(empty.hidden,true);assert.ok(!group.hidden&&!group2.hidden);
console.log('Policy filtering keeps matching group context and accurate counts');

assert.ok(category.includes('if ( $directory_url )') && sidebar.includes('if ( $term_url )'),'Missing landing page must not render dead back links');

for(const token of ['data-policy-open','data-policy-nav-panel','data-policy-back','data-policy-active','aria-controls','aria-current="page"']) assert.ok(sidebar.includes(token),token);
assert.ok(single.includes('balt_policy_root_term')&&single.includes('balt_policy_navigation'));

const element=(textContent='')=>({textContent,hidden:false,dataset:{},attrs:{},events:{},addEventListener(type,fn){this.events[type]=fn;},setAttribute(k,v){this.attrs[k]=v;},focus(){this.focused=true;}});
const search=element();search.value='';
const searchControl={hidden:true,querySelector:()=>search},navEmpty=element(),navStatus=element();navStatus.dataset.countTemplate='%1$s of %2$s policies shown.';
const animations=[];
const list=element();
list.animate=(frames,options)=>animations.push({frames,options});
const standalone=element('700 Deferred Maintenance');
standalone.closest=s=>s==='[data-policy-nav-root]'?list:null;
list.querySelectorAll=()=>[standalone];
function folder(id,label,labels){
 const panel=element(),trigger=element(),button=element(),back=element(),heading=element(label);
 panel.dataset.policyNavPanel=id;button.dataset.policyOpen=id;
 panel.animate=(frames,options)=>animations.push({frames,options});
 button.closest=()=>trigger;
 const children=labels.map(label=>{const item=element(label);item.closest=s=>s==='[data-policy-nav-panel]'?panel:null;return item;});
 panel.querySelector=s=>s==='[data-policy-back]'?back:heading;
 panel.querySelectorAll=()=>children;
 return {panel,trigger,button,back,children};
}
const first=folder('11','Construction & Capital Projects',['100 Construction','101 Capital Project Categories']);
const second=folder('12','Property Transactions',['200 Alienation','201 Sale of Property']);
const nav={dataset:{policyActive:'11'},hasAttribute:()=>true,querySelector:s=>({'[data-policy-search]':searchControl,'[data-policy-empty]':navEmpty,'[data-policy-status]':navStatus,'[data-policy-nav-root]':list})[s],querySelectorAll:s=>({'[data-policy-nav-panel]':[first.panel,second.panel],'[data-policy-open]':[first.button,second.button],'[data-policy-item]':[standalone,...first.children,...second.children]})[s]};
runInNewContext(read('theme/assets/js/policy-filter.js'),{document:{readyState:'complete',querySelectorAll:()=>[nav]},window:{matchMedia:()=>({matches:false})}});
assert.equal(list.hidden,true,'Deep link opens active folder');
assert.equal(first.panel.hidden,false);
assert.equal(second.panel.hidden,true);
assert.equal(first.button.attrs['aria-expanded'],'true');
first.back.events.click();
assert.equal(list.hidden,false);assert.equal(first.panel.hidden,true);assert.equal(first.button.focused,true);
assert.equal(animations.at(-1).frames[0].transform,'translateX(-100%)');
second.button.events.click();
assert.equal(second.panel.hidden,false);assert.equal(second.back.focused,true);
assert.equal(animations.at(-1).frames[0].transform,'translateX(100%)');
search.value='101';search.events.input();
assert.equal(first.panel.hidden,false,'Search finds documents outside active folder');
assert.equal(second.panel.hidden,true);assert.equal(first.children[0].hidden,true);
assert.equal(first.children[1].hidden,false);assert.equal(first.trigger.hidden,true);
assert.equal(navStatus.textContent,'1 of 5 policies shown.');
search.value='capital projects';search.events.input();
assert.ok(first.children.every(item=>!item.hidden),'Folder label search shows all its policies');
search.value='700';search.events.input();
assert.equal(standalone.hidden,false);assert.equal(first.panel.hidden,true);assert.equal(second.panel.hidden,true);
search.value='no match';search.events.input();assert.equal(navEmpty.hidden,false);
search.value='';search.events.input();
assert.equal(list.hidden,true);assert.equal(second.panel.hidden,false,'Clearing search restores previous group');
assert.equal(navEmpty.hidden,true);assert.equal(first.trigger.hidden,false);
console.log('Policy drill-down, focus, cross-folder search and active state passed');

for(const markup of [single,category])assert.ok(markup.includes("md5_file( get_template_directory() . '/assets/js/policy-filter.js' )"),'Policy script must use content-based cache busting');
const versionPattern=/(define\s*\(\s*'BALT_VERSION'\s*,\s*')[^']*('\s*\)\s*;)/;
assert.match(read('theme/functions.php'),versionPattern);
assert.ok(read('node_scripts/zip.js').includes(versionPattern.source),'Bundle must recognize actual theme version declaration');

// The same navigation controller must also work without search fields (ministries).
const ministryNav={...nav,dataset:{policyActive:'11'},querySelector:s=>({'[data-policy-empty]':navEmpty,'[data-policy-nav-root]':list})[s]};
runInNewContext(read('theme/assets/js/policy-filter.js'),{document:{readyState:'complete',querySelectorAll:()=>[ministryNav]},window:{matchMedia:()=>({matches:true})}});
assert.equal(list.hidden,true);
assert.equal(first.panel.hidden,false);
first.back.events.click();assert.equal(list.hidden,false);
second.button.events.click();assert.equal(second.panel.hidden,false);assert.equal(first.panel.hidden,true);
console.log('Ministry drill-down without search and reduced motion passed');

assert.equal(ministryNav.dataset.policyNavReady,'true','Stable-height styling activates only after navigation initialization');
const ministryCSS=read('tailwind/custom/components/ministries.css');
for(const token of ['[data-policy-nav-ready]','grid-area: 1 / 1','display: block !important','visibility: hidden','pointer-events: none','max-height: calc(280px - 1rem)']) assert.ok(ministryCSS.includes(token),token);
for(const p of ['theme/style.css','theme/style-editor.css']) {
 const compiled=read(p);
 assert.ok(compiled.includes('data-policy-nav-ready'),p+' missing stable ministry panel layout');
}
console.log('Ministry stable-height panel layout contracts passed');

assert.equal((category.match(/class="balt-policy-star text-secondary"/g)||[]).length,2,'Both grouped and standalone top-level policies need stars');

assert.ok(sidebar.indexOf('if ( ! $ministry && $term_url )') < sidebar.indexOf('data-sidebar-panel'),'Mobile category backlink precedes dropdown panel');
