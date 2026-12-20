/* ============================================================
 * News PhotoCard Studio — 8 Templates + Interactive Popup Modal
 * Templates: classic, notch_red, prothomalo, jagonews,
 *            dhaka-post, jugantor, kaler-kantho, modern-split
 * ============================================================ */
(function () {
    'use strict';

    window.NPC_TEMPLATE_ORDER = [
        'classic',
        'notch_red',
        'prothomalo',
        'jagonews',
        'dhaka-post',
        'jugantor',
        'kaler-kantho',
        'modern-split'
    ];

    window.NPC_TEMPLATE_META = {
        'classic': {
            name: 'Classic (Top Logo & Date Pill)',
            width: 800,
            height: 800
        },
        'notch_red': {
            name: 'Center Logo Notch (Broadcast Style)',
            width: 800,
            height: 800
        },
        'prothomalo': {
            name: 'Prothom Alo Style',
            width: 1080,
            height: 1080
        },
        'jagonews': {
            name: 'JagoNews Classic',
            width: 1080,
            height: 1080
        },
        'dhaka-post': {
            name: 'Dhaka Post Classic',
            width: 1080,
            height: 1080
        },
        'jugantor': {
            name: 'Jugantor Dark Gradient',
            width: 1080,
            height: 1080
        },
        'kaler-kantho': {
            name: 'Kaler Kantho Dark',
            width: 1080,
            height: 1080
        },
        'modern-split': {
            name: 'Modern Editorial Glass',
            width: 1080,
            height: 1080
        }
    };

    function npcEsc(str) {
        return String(str || '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function npcSocialSvg(type, color, size) {
        size = size || 20;
        var st = 'width:' + size + 'px; height:' + size + 'px; fill:' + (color || 'currentColor') + ';';
        switch (type) {
            case 'facebook':
                return '<svg style="' + st + '" viewBox="0 0 24 24"><path d="M12 2.04c-5.5 0-10 4.49-10 10.02 0 5 3.66 9.15 8.44 9.9v-7h-2.54V12h2.54V9.79c0-2.5 1.5-3.89 3.77-3.89 1.1 0 2.23.2 2.23.2v2.45h-1.26c-1.24 0-1.63.77-1.63 1.56V12h2.77l-.44 2.95h-2.33v7C18.34 21.19 22 17.06 22 12.06c0-5.53-4.5-10.02-10-10.02z"/></svg>';
            case 'twitter':
                return '<svg style="' + st + '" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>';
            case 'instagram':
                return '<svg style="' + st + '" viewBox="0 0 24 24"><path d="M7.8 2h8.4C19.4 2 22 4.6 22 7.8v8.4a5.8 5.8 0 0 1-5.8 5.8H7.8C4.6 22 2 19.4 2 16.2V7.8A5.8 5.8 0 0 1 7.8 2m-.2 2A3.6 3.6 0 0 0 4 7.6v8.8C4 18.39 5.61 20 7.6 20h8.8a3.6 3.6 0 0 0 3.6-3.6V7.6C20 5.61 18.39 4 16.4 4H7.6m8.4 2.4c.54 0 1 .45 1 1 0 .56-.46 1.01-1 1.01s-1-.45-1-1.01c0-.55.46-1 1-1m-4 1.2c2.2 0 4 1.8 4 4s-1.8 4-4 4-4-1.8-4-4 1.8-4 4-4m0 1.6c-1.32 0-2.4 1.08-2.4 2.4 0 1.32 1.08 2.4 2.4 2.4s2.4-1.08 2.4-2.4c0-1.32-1.08-2.4-2.4-2.4z"/></svg>';
            case 'youtube':
                return '<svg style="' + st + '" viewBox="0 0 24 24"><path d="M21.58 7.19c-.23-.86-.91-1.54-1.77-1.77C18.25 5 12 5 12 5s-6.25 0-7.81.42c-.86.23-1.54.91-1.77 1.77C2 8.75 2 12 2 12s0 3.25.42 4.81c.23.86.91 1.54 1.77 1.77C5.75 19 12 19 12 19s6.25 0 7.81-.42c.86-.23 1.54-.91 1.77-1.77C22 15.25 22 12 22 12s0-3.25-.42-4.81zM10 15V9l5.2 3z"/></svg>';
            case 'linkedin':
                return '<svg style="' + st + '" viewBox="0 0 24 24"><path d="M20.45 20.45h-3.56v-5.56c0-1.33-.02-3.04-1.85-3.04-1.85 0-2.14 1.45-2.14 2.94v5.66H9.33V9h3.42v1.56h.05c.48-.9 1.64-1.85 3.36-1.85 3.6 0 4.26 2.37 4.26 5.45v6.29zM5.34 7.43a2.06 2.06 0 1 1 0-4.12 2.06 2.06 0 0 1 0 4.12zM3.55 20.45h3.57V9H3.55v11.45zM22 2H2v20h20V2z"/></svg>';
        }
        return '';
    }

    function npcHalftoneSvg(side) {
        var dots = '';
        var cols = 16;
        var rows = 12;
        var step = 13;
        for (var r = 0; r < rows; r++) {
            for (var c = 0; c < cols; c++) {
                var dx = (side === 'left') ? (c * step + 6) : ((cols - 1 - c) * step + 6);
                var dy = r * step + 6;
                var fadeX = Math.max(0, 1 - (c / (cols - 1)));
                var fadeY = Math.max(0, 0.15 + 0.85 * (r / (rows - 1)));
                var opacity = Math.round(fadeX * fadeY * 0.095 * 1000) / 1000;
                if (opacity > 0.008) {
                    var size = Math.round((2.2 + (fadeX * fadeY * 2.2)) * 100) / 100;
                    var offset = size / 2;
                    dots += '<rect x="' + (dx - offset).toFixed(2) + '" y="' + (dy - offset).toFixed(2) + '" width="' + size + '" height="' + size + '" rx="0.8" fill="#ff5a5a" fill-opacity="' + opacity + '"/>';
                }
            }
        }
        var w = cols * step;
        var h = rows * step;
        return '<svg width="' + w + '" height="' + h + '" viewBox="0 0 ' + w + ' ' + h + '" xmlns="http://www.w3.org/2000/svg" style="display:block;">' + dots + '</svg>';
    }

    function npcComputedFontSize(title, baseSize) {
        var len = String(title || '').length;
        if (len > 135) return Math.max(20, Math.round(baseSize * 0.68));
        if (len > 100) return Math.max(22, Math.round(baseSize * 0.76));
        if (len > 70) return Math.max(24, Math.round(baseSize * 0.84));
        if (len > 45) return Math.max(26, Math.round(baseSize * 0.92));
        return Number(baseSize || 42);
    }

    function npcGetSocialRowHtml(socialLinks, isDark, cardW) {
        var color = isDark ? '#f1f5f9' : '#334155';
        var bg = isDark ? 'rgba(0,0,0,0.35)' : '#f8fafc';
        var border = isDark ? 'rgba(255,255,255,0.14)' : 'rgba(15,23,42,0.08)';
        var items = npcBuildSocialInline(socialLinks, color, 20, 20);
        if (!items) return '';
        return '<div style="width:' + cardW + 'px;height:46px;flex:0 0 46px;display:flex;align-items:center;justify-content:center;gap:28px;padding:0 28px;box-sizing:border-box;background:' + bg + ';color:' + color + ';border-top:1px solid ' + border + ';font-weight:600;">' + items + '</div>';
    }

    function npcGetBannerHtml(state, cardW) {
        if (state.adEnabled !== 'yes' || !state.adBannerUrl) return '';
        var h = Number(state.adBannerHeight || 85);
        if (h < 40) h = 85;
        if (h > 200) h = 200;
        var scaledH = cardW > 800 ? Math.round(h * (cardW / 800)) : h;
        return '<div class="pc-banner-strip" style="width:' + cardW + 'px;height:' + scaledH + 'px;flex:0 0 ' + scaledH + 'px;background-image:url(\'' + npcEsc(state.adBannerUrl) + '\');"></div>';
    }

    function npcBuildSocialInline(socialLinks, color, size, textFs) {
        if (!Array.isArray(socialLinks) || !socialLinks.length) return '';
        var html = '';
        socialLinks.forEach(function (link) {
            if (!link || (!link.text && !link.custom_img && link.type !== 'custom')) return;
            html += '<div style="display:flex;align-items:center;gap:6px;">';
            if (link.type === 'custom' && link.custom_img) {
                html += '<img src="' + npcEsc(link.custom_img) + '" style="width:' + size + 'px;height:' + size + 'px;border-radius:3px;object-fit:cover;" crossorigin="anonymous">';
            } else {
                html += '<span style="display:flex;align-items:center;">' + npcSocialSvg(link.type, color, size) + '</span>';
            }
            if (link.text) {
                html += '<span style="white-space:nowrap;font-size:' + textFs + 'px;">' + npcEsc(link.text) + '</span>';
            }
            html += '</div>';
        });
        return html;
    }

    window.npcGetCardDimensions = function (state, tplKey) {
        var meta = window.NPC_TEMPLATE_META[tplKey] || window.NPC_TEMPLATE_META['classic'];
        var cardW = meta.width;
        var cardH = meta.height;
        var adH = 0;
        if (state.adEnabled === 'yes' && state.adBannerUrl) {
            var baseAdH = Number(state.adBannerHeight || 85);
            if (baseAdH < 40) baseAdH = 85;
            if (baseAdH > 200) baseAdH = 200;
            adH = cardW > 800 ? Math.round(baseAdH * (cardW / 800)) : baseAdH;
        }
        return { width: cardW, baseHeight: cardH, adHeight: adH, totalHeight: cardH + adH };
    };

    window.npcBuildCardHtml = function (state, tplKey) {
        var dims = window.npcGetCardDimensions(state, tplKey);
        var cardW = dims.width;
        var cardH = dims.baseHeight;
        var totalH = dims.totalHeight;

        var logoUrl = state.logoUrl || '';
        var logoShadow = state.logoShadow || '#000000';
        var thumbUrl = state.thumbUrl || '';
        var title = state.title || '';
        var date = state.date || '';
        var category = state.category || 'News';
        var websiteUrl = state.websiteUrl || '';
        var tagline = state.tagline || '';
        var ctaText = tagline || 'বিস্তারিত কমেন্টে';
        var titleFont = state.titleFont || 'SolaimanLipi';
        var dateFont = state.dateFont || 'SolaimanLipi';
        var fontCss = "'" + titleFont + "', 'Noto Sans Bengali', sans-serif";
        var dateFontCss = "'" + dateFont + "', 'Noto Sans Bengali', sans-serif";
        var fontColor = state.fontColor || '#ffffff';
        var titleBg = state.titleBg || '#AA0001';
        var dateBg = state.dateBg || '#AA0001';
        var dateColor = state.dateColor || '#ffffff';
        var footerBg = state.footerBg || '#AA0001';
        var footerColor = state.footerColor || '#ffffff';
        var baseFs = Number(state.titleFs || 42);
        var dateFs = Number(state.dateFs || 18);
        var footerFs = Number(state.footerFs || 22);
        var wmOpacity = Number(state.wmOpacity !== undefined ? state.wmOpacity : 8) / 100;
        var socialLinks = Array.isArray(state.socialLinks) ? state.socialLinks : [];

        var fs = npcComputedFontSize(title, baseFs);
        var fsLarge = npcComputedFontSize(title, Math.max(44, Math.round(baseFs * 1.15)));
        var heroBg = thumbUrl
            ? "background-image:url('" + npcEsc(thumbUrl) + "');background-size:cover;background-position:center top;"
            : "background:linear-gradient(135deg,#dde3ea 0%,#b2bec3 100%);";
        var bannerHtml = npcGetBannerHtml(state, cardW);
        var logoImgTag = logoUrl
            ? '<img src="' + npcEsc(logoUrl) + '" crossorigin="anonymous" alt="">'
            : '<span style="background:rgba(255,255,255,0.92);color:#0f172a;padding:6px 14px;border-radius:6px;font-weight:800;font-size:20px;">LOGO</span>';

        // 1. Classic (800x800 + optional ad)
        if (tplKey === 'classic') {
            var cSocial = npcBuildSocialInline(socialLinks, footerColor, 20, Math.max(10, footerFs - 4));
            var cLogoHtml = logoUrl
                ? '<img src="' + npcEsc(logoUrl) + '" style="height:auto;width:auto;max-width:240px;display:block;" crossorigin="anonymous">'
                : '<div style="background:rgba(255,255,255,0.9);color:#2c3e50;padding:8px 18px;font-size:24px;font-weight:700;border-radius:4px;">YOUR LOGO</div>';
            var cWm = (logoUrl && wmOpacity > 0)
                ? '<div style="position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);opacity:' + wmOpacity + ';width:55%;pointer-events:none;z-index:2;"><img src="' + npcEsc(logoUrl) + '" style="width:100%;height:auto;" crossorigin="anonymous"></div>'
                : '';

            return '<div style="width:' + cardW + 'px;height:' + totalH + 'px;display:flex;flex-direction:column;overflow:hidden;background:#fff;font-family:' + fontCss + ';">' +
                '<div style="width:' + cardW + 'px;height:' + cardH + 'px;flex:0 0 ' + cardH + 'px;display:flex;flex-direction:column;overflow:hidden;position:relative;">' +
                    '<div style="position:relative;width:100%;flex:1 1 auto;min-height:200px;overflow:hidden;' + heroBg + '">' +
                        '<div style="position:absolute;bottom:0;left:0;width:100%;height:160px;background:linear-gradient(to top,rgba(0,0,0,0.65),transparent);z-index:10;"></div>' +
                        '<div style="position:absolute;top:28px;left:28px;z-index:30;filter:drop-shadow(0 2px 6px ' + npcEsc(logoShadow) + ');">' + cLogoHtml + '</div>' +
                        '<div style="position:absolute;top:28px;right:28px;background:' + npcEsc(dateBg) + ';color:' + npcEsc(dateColor) + ';padding:10px 22px;font-weight:bold;font-size:' + dateFs + 'px;border-radius:50px;box-shadow:0 4px 12px rgba(0,0,0,0.3);z-index:30;border:2px solid rgba(255,255,255,0.6);font-family:' + dateFontCss + ';">' + npcEsc(date) + '</div>' +
                    '</div>' +
                    '<div style="position:relative;width:100%;flex:0 0 auto;border-top:5px solid ' + npcEsc(dateBg) + ';box-sizing:border-box;display:flex;flex-direction:column;align-items:center;justify-content:center;padding:28px 50px;text-align:center;overflow:hidden;background-color:' + npcEsc(titleBg) + ';">' +
                        cWm +
                        '<div style="position:relative;z-index:10;width:100%;"><h1 style="margin:0;padding:0;font-size:' + baseFs + 'px;line-height:1.5;font-weight:700;color:' + npcEsc(fontColor) + ';width:100%;font-family:' + fontCss + ';">' + npcEsc(title) + '</h1></div>' +
                    '</div>' +
                    '<div style="width:100%;height:80px;flex:0 0 80px;background:' + npcEsc(footerBg) + ';color:' + npcEsc(footerColor) + ';display:flex;align-items:center;justify-content:center;gap:20px;font-size:' + footerFs + 'px;font-weight:600;letter-spacing:1px;position:relative;overflow:hidden;">' +
                        '<div style="position:absolute;top:0;left:0;width:100%;height:4px;background:rgba(255,255,255,0.1);"></div>' +
                        (websiteUrl ? '<span style="white-space:nowrap;">' + npcEsc(websiteUrl) + '</span>' : '') +
                        (cSocial ? (websiteUrl ? '<span style="opacity:0.4;">|</span>' : '') + '<div style="display:flex;align-items:center;gap:18px;">' + cSocial + '</div>' : '') +
                    '</div>' +
                '</div>' +
                bannerHtml +
                '</div>';
        }

        // 2. Center Logo Notch (Broadcast Style, 800x800 + optional ad)
        if (tplKey === 'notch_red') {
            var footerTfs = Math.max(14, Math.min(20, footerFs - 3));
            var dateTfs = Math.max(14, Math.min(20, dateFs));
            var nSocial = npcBuildSocialInline(socialLinks, footerColor, 16, Math.max(12, footerTfs - 2));
            var dotsBottom = nSocial ? 94 : 54;
            var nLogo = logoUrl
                ? '<img src="' + npcEsc(logoUrl) + '" style="max-height:54px;max-width:225px;width:auto;height:auto;display:block;filter:drop-shadow(0 2px 4px ' + npcEsc(logoShadow) + ');" crossorigin="anonymous">'
                : '<div style="color:#ffffff;font-size:22px;font-weight:800;letter-spacing:1.5px;text-transform:uppercase;">YOUR LOGO</div>';
            var nWm = (logoUrl && wmOpacity > 0)
                ? '<div style="position:absolute;top:48%;left:50%;transform:translate(-50%,-50%);opacity:' + wmOpacity + ';width:46%;"><img src="' + npcEsc(logoUrl) + '" style="width:100%;height:auto;" crossorigin="anonymous"></div>'
                : '';

            return '<div style="width:' + cardW + 'px;height:' + totalH + 'px;display:flex;flex-direction:column;overflow:hidden;background:' + npcEsc(titleBg) + ';font-family:' + fontCss + ';">' +
                '<div style="width:' + cardW + 'px;height:' + cardH + 'px;flex:0 0 ' + cardH + 'px;display:flex;flex-direction:column;overflow:hidden;position:relative;">' +
                    '<div style="position:relative;width:100%;flex:1 1 auto;min-height:240px;overflow:hidden;' + heroBg + '"></div>' +
                    '<div style="position:relative;width:100%;flex:0 0 auto;background-color:' + npcEsc(titleBg) + ';background-image:radial-gradient(ellipse at 50% 62%, rgba(255,60,60,0.14) 0%, rgba(0,0,0,0.34) 100%);display:flex;flex-direction:column;overflow:visible;">' +
                        '<div style="position:absolute;top:0;left:0;width:100%;height:100%;overflow:hidden;pointer-events:none;z-index:0;">' +
                            '<div style="position:absolute;top:0;left:0;width:100%;height:100%;background:linear-gradient(180deg, rgba(0,0,0,0.22) 0%, rgba(0,0,0,0) 28%, rgba(0,0,0,0.20) 100%);"></div>' +
                            '<div style="position:absolute;bottom:' + dotsBottom + 'px;left:0;">' + npcHalftoneSvg('left') + '</div>' +
                            '<div style="position:absolute;bottom:' + dotsBottom + 'px;right:0;">' + npcHalftoneSvg('right') + '</div>' +
                            nWm +
                        '</div>' +
                        '<div style="position:absolute;top:-61px;left:50%;transform:translateX(-50%);width:348px;height:64px;z-index:20;">' +
                            '<svg width="348" height="64" viewBox="0 0 348 64" xmlns="http://www.w3.org/2000/svg" style="display:block;position:absolute;top:0;left:0;">' +
                                '<path d="M 0,64 C 34,64 46,50 50,26 L 52,15 C 54,5 62,0 74,0 L 274,0 C 286,0 294,5 296,15 L 298,26 C 302,50 314,64 348,64 Z" fill="' + npcEsc(titleBg) + '"/>' +
                                '<path d="M 0,64 C 34,64 46,50 50,26 L 52,15 C 54,5 62,0 74,0 L 274,0 C 286,0 294,5 296,15 L 298,26 C 302,50 314,64 348,64 Z" fill="#000000" fill-opacity="0.22"/>' +
                            '</svg>' +
                            '<div style="position:relative;z-index:2;width:100%;height:100%;display:flex;align-items:center;justify-content:center;padding:8px 58px 4px;box-sizing:border-box;">' + nLogo + '</div>' +
                        '</div>' +
                        '<div style="position:relative;z-index:10;width:100%;display:flex;align-items:center;justify-content:center;padding:34px 46px 32px;box-sizing:border-box;text-align:center;">' +
                            '<h1 style="margin:0;padding:0;font-size:' + fs + 'px;line-height:1.4;font-weight:700;color:' + npcEsc(fontColor) + ';width:100%;text-shadow:0 2px 6px rgba(0,0,0,0.22);font-family:' + fontCss + ';">' + npcEsc(title) + '</h1>' +
                        '</div>' +
                        '<div style="position:relative;z-index:10;width:100%;height:54px;flex:0 0 54px;border-top:1px solid rgba(255,255,255,0.20);background-color:' + npcEsc(footerBg) + ';background-image:linear-gradient(180deg, rgba(0,0,0,0.28) 0%, rgba(0,0,0,0.42) 100%);color:' + npcEsc(footerColor) + ';display:flex;align-items:center;justify-content:space-between;padding:0 30px;box-sizing:border-box;font-weight:500;font-family:' + dateFontCss + ';">' +
                            '<span style="flex:1 1 0;text-align:left;white-space:nowrap;font-size:' + dateTfs + 'px;">' + npcEsc(date) + '</span>' +
                            '<span style="flex:1 1 0;text-align:center;white-space:nowrap;font-size:' + footerTfs + 'px;font-weight:600;">' + npcEsc(tagline) + '</span>' +
                            '<span style="flex:1 1 0;text-align:right;white-space:nowrap;font-size:' + footerTfs + 'px;letter-spacing:0.2px;">' + npcEsc(websiteUrl) + '</span>' +
                        '</div>' +
                        (nSocial ? '<div style="position:relative;z-index:10;width:100%;height:40px;flex:0 0 40px;border-top:1px solid rgba(255,255,255,0.12);background-color:' + npcEsc(footerBg) + ';background-image:linear-gradient(180deg, rgba(0,0,0,0.40) 0%, rgba(0,0,0,0.52) 100%);color:' + npcEsc(footerColor) + ';display:flex;align-items:center;justify-content:center;gap:24px;padding:0 24px;box-sizing:border-box;font-weight:500;">' + nSocial + '</div>' : '') +
                    '</div>' +
                '</div>' +
                bannerHtml +
                '</div>';
        }

        // 3. Prothom Alo Style (1080x1080 + optional ad)
        if (tplKey === 'prothomalo') {
            var paSocialRow = npcGetSocialRowHtml(socialLinks, false, cardW);
            return '<div style="width:' + cardW + 'px;height:' + totalH + 'px;display:flex;flex-direction:column;overflow:hidden;background:#fff;">' +
                '<div class="pc-tpl-prothomalo" style="--pc-accent:#D9251D;--pc-bg:#FFFFFF;--pc-title-color:#D9251D;font-family:' + fontCss + ';width:' + cardW + 'px;height:' + cardH + 'px;flex:0 0 ' + cardH + 'px;">' +
                    '<div class="pa-hero" style="' + heroBg + '"></div>' +
                    '<div class="pa-divider"><div class="pa-logo-circle">' + logoImgTag + '</div></div>' +
                    '<div class="pa-title-wrap"><h1 class="pa-title" style="font-size:' + fsLarge + 'px;color:#D9251D;">' + npcEsc(title) + '</h1></div>' +
                    '<div class="pa-footer" style="background:#FFFFFF;color:#111111;">' +
                        '<span style="font-family:' + dateFontCss + ';">📅 ' + npcEsc(date) + '</span>' +
                        '<span style="color:#D9251D;">«« ' + npcEsc(ctaText) + ' »»</span>' +
                        '<span style="text-align:right;">🌐 ' + npcEsc(websiteUrl) + '</span>' +
                    '</div>' +
                    paSocialRow +
                '</div>' +
                bannerHtml +
                '</div>';
        }

        // 4. JagoNews Classic (1080x1080 + optional ad)
        if (tplKey === 'jagonews') {
            var jnSocialRow = npcGetSocialRowHtml(socialLinks, false, cardW);
            return '<div style="width:' + cardW + 'px;height:' + totalH + 'px;display:flex;flex-direction:column;overflow:hidden;background:#fff;">' +
                '<div class="pc-tpl-jagonews" style="--pc-accent:#E31B23;--pc-bg:#FFFFFF;--pc-title-color:#0B0F19;font-family:' + fontCss + ';width:' + cardW + 'px;height:' + cardH + 'px;flex:0 0 ' + cardH + 'px;">' +
                    '<div class="jn-top"><div class="jn-date" style="color:#111827;font-family:' + dateFontCss + ';">📅 ' + npcEsc(date) + '</div><div class="jn-logo">' + logoImgTag + '</div></div>' +
                    '<div class="jn-hero-wrap"><div class="jn-hero" style="' + heroBg + '"></div></div>' +
                    '<div class="jn-title-wrap"><h1 class="jn-title" style="font-size:' + fsLarge + 'px;color:#0b0f19;">“' + npcEsc(title) + '”</h1></div>' +
                    '<div class="jn-footer" style="background:#FFFFFF;color:#475569;"><span>' + npcEsc(ctaText) + '</span><span>🌐 ' + npcEsc(websiteUrl) + '</span></div>' +
                    jnSocialRow +
                '</div>' +
                bannerHtml +
                '</div>';
        }

        // 5. Dhaka Post Classic (1080x1080 + optional ad)
        if (tplKey === 'dhaka-post') {
            var dpSocialRow = npcGetSocialRowHtml(socialLinks, false, cardW);
            return '<div style="width:' + cardW + 'px;height:' + totalH + 'px;display:flex;flex-direction:column;overflow:hidden;background:#fff;">' +
                '<div class="pc-tpl-dhaka-post" style="--pc-accent:#0F766E;--pc-bg:#FFFFFF;--pc-title-color:#0F172A;font-family:' + fontCss + ';width:' + cardW + 'px;height:' + cardH + 'px;flex:0 0 ' + cardH + 'px;">' +
                    '<div class="dp-top"><div class="dp-date" style="color:#0f172a;font-family:' + dateFontCss + ';">' + npcEsc(date) + '</div><div class="dp-logo">' + logoImgTag + '</div></div>' +
                    '<div class="dp-hero" style="' + heroBg + '"></div>' +
                    '<div class="dp-title-wrap"><h1 class="dp-title" style="font-size:' + fsLarge + 'px;color:#0f172a;">' + npcEsc(title) + '</h1></div>' +
                    '<div class="dp-footer" style="background:#FFFFFF;color:#0F172A;"><span>«« ' + npcEsc(ctaText) + ' »»</span><span>' + npcEsc(websiteUrl) + '</span></div>' +
                    dpSocialRow +
                '</div>' +
                bannerHtml +
                '</div>';
        }

        // 6. Jugantor Dark Gradient (1080x1080 + optional ad)
        if (tplKey === 'jugantor') {
            var jgSocialRow = npcGetSocialRowHtml(socialLinks, true, cardW);
            return '<div style="width:' + cardW + 'px;height:' + totalH + 'px;display:flex;flex-direction:column;overflow:hidden;background:#0A0E14;">' +
                '<div class="pc-tpl-jugantor" style="--pc-accent:#6D0011;--pc-bg:#0A0E14;--pc-title-color:#FFFFFF;font-family:' + fontCss + ';width:' + cardW + 'px;height:' + cardH + 'px;flex:0 0 ' + cardH + 'px;">' +
                    '<div class="jg-photo" style="' + heroBg + '"></div>' +
                    '<div class="jg-base">' +
                        '<div class="jg-main">' +
                            '<div class="jg-date" style="font-family:' + dateFontCss + ';">' + npcEsc(date) + '</div>' +
                            '<h1 class="jg-title" style="font-size:' + fsLarge + 'px;">' + npcEsc(title) + '</h1>' +
                        '</div>' +
                        '<div class="jg-footer">' +
                            '<div><div style="font-size:24px;font-weight:700;">' + npcEsc(ctaText) + '</div><div style="font-size:26px;font-weight:800;margin-top:4px;">🌐 ' + npcEsc(websiteUrl) + '</div></div>' +
                            '<div class="jg-logo">' + logoImgTag + '</div>' +
                        '</div>' +
                    '</div>' +
                    jgSocialRow +
                '</div>' +
                bannerHtml +
                '</div>';
        }

        // 7. Kaler Kantho Dark (1080x1080 + optional ad)
        if (tplKey === 'kaler-kantho') {
            var kkSocialRow = npcGetSocialRowHtml(socialLinks, true, cardW);
            return '<div style="width:' + cardW + 'px;height:' + totalH + 'px;display:flex;flex-direction:column;overflow:hidden;background:#0B1220;">' +
                '<div class="pc-tpl-kaler-kantho" style="--pc-accent:#1E293B;--pc-bg:#0B1220;--pc-title-color:#FFFFFF;font-family:' + fontCss + ';width:' + cardW + 'px;height:' + cardH + 'px;flex:0 0 ' + cardH + 'px;">' +
                    '<div class="kk-top" style="' + heroBg + '">' +
                        '<div class="kk-date" style="font-family:' + dateFontCss + ';">' + npcEsc(date) + '</div>' +
                        '<div class="kk-corner">' + logoImgTag + '</div>' +
                    '</div>' +
                    '<div class="kk-body"><h1 class="kk-title" style="font-size:' + fsLarge + 'px;">' + npcEsc(title) + '</h1></div>' +
                    '<div class="kk-footer" style="background:#0B1220;color:#CBD5E1;"><span>● ' + npcEsc(ctaText) + '</span><span>🌐 ' + npcEsc(websiteUrl) + '</span></div>' +
                    kkSocialRow +
                '</div>' +
                bannerHtml +
                '</div>';
        }

        // 8. Modern Editorial Glass (1080x1080 + optional ad)
        var msSocialRow = npcGetSocialRowHtml(socialLinks, true, cardW);
        return '<div style="width:' + cardW + 'px;height:' + totalH + 'px;display:flex;flex-direction:column;overflow:hidden;background:#0F172A;">' +
            '<div class="pc-tpl-modern-split" style="--pc-accent:#B91C1C;--pc-bg:#0F172A;--pc-title-color:#FFFFFF;font-family:' + fontCss + ';width:' + cardW + 'px;height:' + cardH + 'px;flex:0 0 ' + cardH + 'px;">' +
                '<div class="ms-bg" style="' + heroBg + '"></div>' +
                '<div class="ms-scrim"></div>' +
                '<div class="ms-topbar"><span class="ms-cat">' + npcEsc(category) + '</span><div class="ms-logo">' + logoImgTag + '</div></div>' +
                '<div class="ms-content">' +
                    '<div class="ms-author" style="font-family:' + dateFontCss + ';"><span>📅 ' + npcEsc(date) + '</span></div>' +
                    '<h1 class="ms-title" style="font-size:' + fsLarge + 'px;">' + npcEsc(title) + '</h1>' +
                    '<div class="ms-footer" style="color:#E2E8F0;"><span>' + npcEsc(ctaText) + '</span><span>🌐 ' + npcEsc(websiteUrl) + '</span></div>' +
                '</div>' +
                (msSocialRow ? '<div style="position:relative;z-index:4;">' + msSocialRow + '</div>' : '') +
            '</div>' +
            bannerHtml +
            '</div>';
    };

    window.npcShowToast = function (msg, isError) {
        var el = document.getElementById('npc-pc-toast');
        if (!el) {
            el = document.createElement('div');
            el.id = 'npc-pc-toast';
            el.className = 'pc-toast';
            document.body.appendChild(el);
        }
        el.className = 'pc-toast' + (isError ? ' error' : '');
        el.innerHTML = (isError ? '<span>⚠</span>' : '<span style="color:#4ade80;">✓</span>') + '<span>' + npcEsc(msg) + '</span>';
        requestAnimationFrame(function () { el.classList.add('show'); });
        clearTimeout(window.NPC_TOAST_TIMER);
        window.NPC_TOAST_TIMER = setTimeout(function () { el.classList.remove('show'); }, 3200);
    };

    window.npcRenderInto = function (rootId, boxId, state, tplKey, maxW, maxH) {
        var root = document.getElementById(rootId);
        var box = document.getElementById(boxId);
        if (!root || !box) return;

        var dims = window.npcGetCardDimensions(state, tplKey);
        root.style.width = dims.width + 'px';
        root.style.height = dims.totalHeight + 'px';
        root.innerHTML = window.npcBuildCardHtml(state, tplKey);

        var scaleW = (maxW || 420) / dims.width;
        var scaleH = maxH ? (maxH / dims.totalHeight) : scaleW;
        var scale = Math.min(scaleW, scaleH);

        box.style.width = Math.round(dims.width * scale) + 'px';
        box.style.height = Math.round(dims.totalHeight * scale) + 'px';
        root.style.transform = 'scale(' + scale + ')';
    };

    /* ---- Interactive Popup Modal Controls ---- */
    window.npcSelectModalTemplate = function (tplKey) {
        if (!window.NPC_STUDIO_DATA) return;
        window.NPC_STUDIO_DATA.activeTemplate = tplKey;
        document.querySelectorAll('#npc-studio-modal .pc-tpl-icon-btn').forEach(function (btn) {
            btn.classList.toggle('active', btn.getAttribute('data-template') === tplKey);
        });
        var maxW = Math.min(440, window.innerWidth - 80);
        var maxH = Math.max(280, window.innerHeight - 170);
        window.npcRenderInto('npc-modal-canvas-root', 'npc-modal-scale-box', window.NPC_STUDIO_DATA, tplKey, maxW, maxH);
    };

    window.npcOpenModal = function () {
        var modal = document.getElementById('npc-studio-modal');
        if (!modal || !window.NPC_STUDIO_DATA) return;
        modal.classList.add('is-open');
        document.body.style.overflow = 'hidden';
        window.npcSelectModalTemplate(window.NPC_STUDIO_DATA.activeTemplate || window.NPC_STUDIO_DATA.defaultTemplate || 'classic');
    };

    window.npcCloseModal = function () {
        var modal = document.getElementById('npc-studio-modal');
        if (!modal) return;
        modal.classList.remove('is-open');
        document.body.style.overflow = '';
    };

    function npcCaptureCanvas(cb, onErr) {
        var state = window.NPC_STUDIO_DATA;
        if (!state || typeof html2canvas !== 'function') {
            if (typeof onErr === 'function') onErr();
            window.npcShowToast('Card generator library not loaded.', true);
            return;
        }
        var tplKey = state.activeTemplate || state.defaultTemplate || 'classic';
        var dims = window.npcGetCardDimensions(state, tplKey);

        var off = document.createElement('div');
        off.style.position = 'fixed';
        off.style.left = '-99999px';
        off.style.top = '0';
        off.style.width = dims.width + 'px';
        off.style.height = dims.totalHeight + 'px';
        off.innerHTML = window.npcBuildCardHtml(state, tplKey);
        document.body.appendChild(off);

        var target = off.firstElementChild;
        html2canvas(target, {
            useCORS: true,
            allowTaint: true,
            scale: dims.width <= 860 ? 2 : 1,
            backgroundColor: '#ffffff',
            width: dims.width,
            height: dims.totalHeight,
            logging: false
        }).then(function (canvas) {
            document.body.removeChild(off);
            cb(canvas);
        }).catch(function () {
            document.body.removeChild(off);
            if (typeof onErr === 'function') onErr();
            window.npcShowToast('Could not generate Photo Card image.', true);
        });
    }

    window.npcDownloadModalPng = function (btn) {
        if (btn) { btn.disabled = true; btn.style.opacity = '0.5'; }
        window.npcShowToast('Generating PNG...');
        npcCaptureCanvas(function (canvas) {
            var state = window.NPC_STUDIO_DATA || {};
            var link = document.createElement('a');
            link.download = (state.slug || 'news-card') + '-' + (state.activeTemplate || 'classic') + '.png';
            link.href = canvas.toDataURL('image/png');
            link.click();
            if (btn) { btn.disabled = false; btn.style.opacity = ''; }
            window.npcShowToast('Photo Card PNG downloaded!');
        }, function () {
            if (btn) { btn.disabled = false; btn.style.opacity = ''; }
        });
    };

    window.npcShareSocial = function (platform) {
        var state = window.NPC_STUDIO_DATA || {};
        var url = encodeURIComponent(state.shareLink || window.location.href);
        var title = encodeURIComponent(state.title || '');
        if (platform === 'facebook') {
            window.open('https://www.facebook.com/sharer/sharer.php?u=' + url, '_blank', 'noopener,width=640,height=520');
        } else if (platform === 'whatsapp') {
            window.open('https://api.whatsapp.com/send?text=' + title + '%20' + url, '_blank', 'noopener');
        }
    };

    window.npcShareModalImage = function (btn) {
        if (btn) { btn.disabled = true; btn.style.opacity = '0.5'; }
        npcCaptureCanvas(function (canvas) {
            if (btn) { btn.disabled = false; btn.style.opacity = ''; }
            var state = window.NPC_STUDIO_DATA || {};
            canvas.toBlob(function (blob) {
                if (blob && navigator.share && navigator.canShare) {
                    var file = new File([blob], (state.slug || 'news') + '-photocard.png', { type: 'image/png' });
                    if (navigator.canShare({ files: [file] })) {
                        navigator.share({
                            title: state.title || '',
                            text: state.title || '',
                            url: state.shareLink || window.location.href,
                            files: [file]
                        }).catch(function () {});
                        return;
                    }
                }
                var link = document.createElement('a');
                link.download = (state.slug || 'news') + '-photocard.png';
                link.href = canvas.toDataURL('image/png');
                link.click();
                window.npcShowToast('Photo Card PNG saved! Ready to share.');
            }, 'image/png');
        }, function () {
            if (btn) { btn.disabled = false; btn.style.opacity = ''; }
        });
    };

    document.addEventListener('click', function (e) {
        var trigger = e.target.closest('#mjashik-download-card-btn, .mjashik-open-card-modal');
        if (trigger && document.getElementById('npc-studio-modal') && window.NPC_STUDIO_DATA) {
            e.preventDefault();
            e.stopPropagation();
            window.npcOpenModal();
            return;
        }
        var modal = document.getElementById('npc-studio-modal');
        if (modal && e.target === modal) {
            window.npcCloseModal();
        }
    }, true);

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            window.npcCloseModal();
        }
    });

    window.addEventListener('resize', function () {
        var modal = document.getElementById('npc-studio-modal');
        if (modal && modal.classList.contains('is-open') && window.NPC_STUDIO_DATA) {
            window.npcSelectModalTemplate(window.NPC_STUDIO_DATA.activeTemplate || 'classic');
        }
    });
})();
