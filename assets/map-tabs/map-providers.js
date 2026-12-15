// 사무소 지도 탭: 카카오(기본) 위에 네이버·티맵·구글 지도를 탭으로 바꿔 볼 수 있게 함(2026-12-16 델라).
// 홈 '오시는 길'(.directions-map-wrap)에 쓴다. 눌렀을 때만 그 지도를 불러온다.
// 네이버·티맵 키는 사이트 주소(도메인)를 각 서비스 키 설정에 허용해야 지도가 뜬다(공개용 키).
(function () {
	var NAVER_KEY = 'oc65nq16ly';
	// 네이버 키 2개 사용: 허용 주소 10개 제한 때문에 dongju-main 키에 등록된 사이트는 그 키로 (2026-12-16 델라)
	if (/^(www\.)?(dongju-lawfirm\.com|trafficdrinking-law-dongju\.com|dongju-criminal-victim\.com|foreign-law-dongju\.com|criminal-law-dongju\.com|student-tomolaw\.com|fraudembezzlement-dongju\.com|readerself\.com|suffecool\.net|xn--z92bxy2dq4n5saj51ac2a47b75rb5y\.kr)$/.test(location.hostname)) NAVER_KEY = 'gze4rmlaz6';
	var TMAP_KEY = 'TVMuk0OslQ3kDVGlmUlIq56QtL07Vae13CvQQ2Qm';
	var OFFICE = { lat: 37.286746, lng: 127.055972 };
	var ICON_BASE = (window.dellaMapIcons || '') ;
	var TABS = [
		{ id: 'kakao', label: '카카오', sfx: '맵', img: 'ico-kakao.webp' },
		{ id: 'naver', label: '네이버', sfx: ' 지도', img: 'ico-naver.webp' },
		{ id: 'tmap', label: '티맵', img: 'ico-tmap.webp' },
		{ id: 'google', label: '구글', sfx: ' 지도', img: 'ico-google.webp' }
	];

	var wrap = document.querySelector('.directions-map-wrap');
	if (!wrap) return;

	var css = document.createElement('style');
	css.textContent =
		'.directions-map-wrap.has-map-tabs{margin-bottom:0;border-bottom-left-radius:0;border-bottom-right-radius:0}' +
		'.map-alt{display:none;position:absolute;top:0;left:0;width:100%;height:100%;z-index:20;background:#f4f4f5}' +
		'.map-alt.on{display:block}' +
		'.map-alt iframe,.map-alt .map-alt-canvas{display:block;width:100%;height:100%;border:0}' +
		'.map-alt .map-alt-msg{position:absolute;top:50%;left:0;right:0;margin:-12px 0 0;text-align:center;font-size:14px;color:#52525b}' +
		'.map-tabs{display:grid;grid-template-columns:repeat(4,1fr);margin:0 0 2rem;padding:0;list-style:none;border:1px solid #e3e4e8;border-top:0;border-radius:0 0 8px 8px;overflow:hidden;background:#fff;font-size:15px}' +
		'.map-tabs button{position:relative;box-sizing:border-box;display:flex;align-items:center;justify-content:center;gap:9px;margin:0;padding:0 8px;width:auto;height:56px;border:0;border-left:1px solid #eceef2;border-radius:0;background:#fff;color:#6b7280;font-family:inherit;font-size:15px;font-weight:500;line-height:1;letter-spacing:0;cursor:pointer;transition:background .15s,color .15s}' +
		'.map-tabs button:first-child{border-left:0}' +
		'.map-tabs button:hover{background:#f7f8fa;color:#1a1a1a}' +
		'.map-tabs button.on{background:#f7f8fa;color:#111827;font-weight:700}' +
		'.map-tabs button.on:before{content:"";position:absolute;left:0;right:0;top:0;height:3px;background:var(--della-point-color,#88783c)}' +
		'.map-tabs .mt-ico{display:block;flex:0 0 22px;width:22px;height:22px;border-radius:5px;object-fit:contain;filter:grayscale(.55);opacity:.8;transition:filter .15s,opacity .15s}' +
		'.map-tabs button:hover .mt-ico,.map-tabs button.on .mt-ico{filter:none;opacity:1}' +
		'@media screen and (max-width:767px){.map-tabs{font-size:13px}.map-tabs button{height:48px;gap:5px;padding:0 3px;font-size:13px}.map-tabs .mt-ico{flex-basis:18px;width:18px;height:18px}.map-tabs .mt-sfx{display:none}}';
	document.head.appendChild(css);

	var naverPromise = null, naverFailed = false;
	window.navermap_authFailure = function () { naverFailed = true; };
	function loadNaver() {
		if (window.naver && window.naver.maps && window.naver.maps.Map) return Promise.resolve();
		if (naverPromise) return naverPromise;
		naverPromise = new Promise(function (resolve, reject) {
			var s = document.createElement('script');
			s.src = 'https://oapi.map.naver.com/openapi/v3/maps.js?ncpKeyId=' + encodeURIComponent(NAVER_KEY);
			s.async = true;
			s.onload = function () {
				var t0 = Date.now();
				(function wait() {
					if (window.naver && window.naver.maps && window.naver.maps.Map) return resolve();
					if (Date.now() - t0 > 8000) return reject(new Error('naver'));
					setTimeout(wait, 50);
				})();
			};
			s.onerror = function () { naverPromise = null; reject(new Error('naver')); };
			document.head.appendChild(s);
		});
		return naverPromise;
	}

	function msg(pane, text) {
		pane.innerHTML = '';
		var p = document.createElement('p');
		p.className = 'map-alt-msg';
		p.textContent = text;
		pane.appendChild(p);
	}

	function build(pane, id, office) {
		if (pane.getAttribute('data-built') === '1') return;
		pane.setAttribute('data-built', '1');
		if (id === 'google') {
			var f = document.createElement('iframe');
			f.title = '구글 지도';
			f.loading = 'lazy';
			f.referrerPolicy = 'no-referrer-when-downgrade';
			f.src = 'https://maps.google.com/maps?q=' + office.lat + ',' + office.lng + '&z=17&hl=ko&output=embed';
			pane.appendChild(f);
		} else if (id === 'tmap') {
			var t = document.createElement('iframe');
			t.title = '티맵';
			t.loading = 'lazy';
			t.referrerPolicy = 'no-referrer-when-downgrade';
			t.srcdoc = '<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">' +
				'<style>html,body,#map{width:100%;height:100%;margin:0;padding:0}</style>' +
				'<script src="https://apis.openapi.sk.com/tmap/vectorjs?version=1&appKey=' + TMAP_KEY + '"><\/script></head><body><div id="map"></div>' +
				'<script>(function(){function r(){if(!window.Tmapv3)return;var p=new window.Tmapv3.LatLng(' + office.lat + ',' + office.lng + ');' +
				'var m=new window.Tmapv3.Map("map",{center:p,width:"100%",height:"100%",zoom:16});new window.Tmapv3.Marker({position:p,map:m});}' +
				'if(document.readyState==="complete"){r();}else{window.addEventListener("load",r);}})();<\/script></body></html>';
			pane.appendChild(t);
		} else if (id === 'naver') {
			msg(pane, '네이버 지도를 불러오는 중입니다');
			loadNaver().then(function () {
				var maps = window.naver.maps;
				var canvas = document.createElement('div');
				canvas.className = 'map-alt-canvas';
				pane.innerHTML = '';
				pane.appendChild(canvas);
				var pos = new maps.LatLng(office.lat, office.lng);
				var map = new maps.Map(canvas, { center: pos, zoom: 16 });
				new maps.Marker({ position: pos, map: map });
				setTimeout(function () {
					if (naverFailed) msg(pane, '네이버 지도를 불러오지 못했습니다');
				}, 1500);
			}).catch(function () {
				pane.removeAttribute('data-built');
				msg(pane, '네이버 지도를 불러오지 못했습니다');
			});
		}
	}

	var tabs = document.createElement('nav');
	tabs.className = 'map-tabs';
	tabs.setAttribute('aria-label', '지도 종류');
	var panes = {};
	var btns = {};
	TABS.forEach(function (tab) {
		var b = document.createElement('button');
		b.type = 'button';
		var ico = document.createElement('img');
		ico.className = 'mt-ico';
		ico.src = ICON_BASE + tab.img; ico.alt = ''; ico.width = 22; ico.height = 22;
		b.appendChild(ico);
		b.appendChild(document.createTextNode(tab.label));
		if (tab.sfx) {
			var sx = document.createElement('span');
			sx.className = 'mt-sfx';
			sx.textContent = tab.sfx;
			b.appendChild(sx);
		}
		b.setAttribute('aria-pressed', tab.id === 'kakao' ? 'true' : 'false');
		if (tab.id === 'kakao') b.className = 'on';
		btns[tab.id] = b;
		tabs.appendChild(b);
		if (tab.id !== 'kakao') {
			var pane = document.createElement('div');
			pane.className = 'map-alt';
			panes[tab.id] = pane;
			wrap.appendChild(pane);
		}
		b.addEventListener('click', function () {
			TABS.forEach(function (o) {
				var on = o.id === tab.id;
				btns[o.id].className = on ? 'on' : '';
				btns[o.id].setAttribute('aria-pressed', on ? 'true' : 'false');
				if (panes[o.id]) panes[o.id].classList.toggle('on', on);
			});
			if (panes[tab.id]) build(panes[tab.id], tab.id, OFFICE);
		});
	});
	wrap.classList.add('has-map-tabs');
	wrap.parentNode.insertBefore(tabs, wrap.nextSibling);
})();
