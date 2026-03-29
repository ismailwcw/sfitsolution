let Na = class {
    constructor() {
        this._events = {};
    }
    on(t, e, i) {
        (i === void 0 && (i = {}),
            this._events[t] || (this._events[t] = []),
            this._events[t].push({callback: e, options: i}));
    }
    off(t, e) {
        e ? (this._events[t] = this._events[t].filter((i) => i.callback !== e)) : (this._events[t] = []);
    }
    trigger(t) {
        this._events[t] &&
            this._events[t].forEach((e) => {
                (e.callback.call(this, ...[].slice.call(arguments, 1)), e.options.once && this.off(t, e.callback));
            });
    }
};
function Us() {
    return (
        (Us = Object.assign
            ? Object.assign.bind()
            : function (n) {
                  for (var t = 1; t < arguments.length; t++) {
                      var e = arguments[t];
                      for (var i in e) Object.prototype.hasOwnProperty.call(e, i) && (n[i] = e[i]);
                  }
                  return n;
              }),
        Us.apply(this, arguments)
    );
}
class bu extends Na {
    constructor(t) {
        (super(),
            (this.options = Us({init: !0, define: null}, t)),
            (this.store = new Map()),
            (this.registry = new Map()),
            (this.isFullyLoaded = !1),
            this.options.define && this.defineAll(this.options.define),
            this.options.init && this.init());
    }
    init() {
        try {
            const t = this;
            return Promise.resolve(t.waitFullLoad()).then(function () {
                return Promise.resolve(t.executeAll('init')).then(function () {
                    return Promise.resolve(t.executeAll('enter')).then(function () {
                        return Promise.resolve(t.executeAll('complete')).then(function () {});
                    });
                });
            });
        } catch (t) {
            return Promise.reject(t);
        }
    }
    refresh(t, e, i) {
        (t === void 0 && (t = !0), e === void 0 && (e = !0), i === void 0 && (i = !0));
        try {
            const r = this,
                s = [],
                o = [];
            return (
                r.registry.forEach((a, l) => {
                    const u = r.store.get(l) || [],
                        h = new Set(a.assign ? r.queryAll(a.assign) : []);
                    (u.forEach((f) => {
                        if (a.assign) {
                            var d;
                            (d = f.el) != null && d.isConnected
                                ? (t && o.push(r.executeInstance(f, 'refresh')), h.delete(f.el))
                                : i && s.push(r.detach(f, e));
                        } else t && o.push(r.executeInstance(f, 'refresh'));
                    }),
                        h.forEach((f) => {
                            o.push(r.attach(l, f));
                        }));
                }),
                Promise.resolve(Promise.all(s)).then(function () {
                    return (t && r.trigger('refresh'), Promise.all(o));
                })
            );
        } catch (r) {
            return Promise.reject(r);
        }
    }
    executeAll(t) {
        t === void 0 && (t = 'init');
        try {
            const e = this,
                i = [];
            return (
                e.trigger(t),
                e.store.forEach((r) => {
                    r.forEach((s) => i.push(e.executeInstance(s, t)));
                }),
                Promise.all(i)
            );
        } catch (e) {
            return Promise.reject(e);
        }
    }
    executeInstance(t, e) {
        e === void 0 && (e = 'init');
        try {
            const i = 'on' + e.charAt(0).toUpperCase() + e.slice(1);
            return t[i] ? Promise.resolve((t._executors[e] = t[i]())) : Promise.resolve();
        } catch (i) {
            return Promise.reject(i);
        }
    }
    wait(t, e, i) {
        (e === void 0 && (e = 'init'), i === void 0 && (i = 0));
        try {
            const r = this;
            return Promise.resolve(r.waitInstance(r.get(t, i), e));
        } catch (r) {
            return Promise.reject(r);
        }
    }
    waitAll(t, e) {
        e === void 0 && (e = 'init');
        try {
            const i = this,
                r = [];
            return (
                i.store.get(t).forEach((s) => {
                    r.push(i.waitInstance(s, e));
                }),
                Promise.all(r)
            );
        } catch (i) {
            return Promise.reject(i);
        }
    }
    waitInstance(t, e) {
        e === void 0 && (e = 'init');
        try {
            return Promise.resolve(t._executors[e]);
        } catch (i) {
            return Promise.reject(i);
        }
    }
    waitFullLoad() {
        try {
            const t = this;
            return Promise.resolve(
                new Promise((e) => {
                    document.readyState === 'complete' ? e() : window.addEventListener('load', () => e());
                }),
            ).then(function () {
                t.isFullyLoaded = !0;
            });
        } catch (t) {
            return Promise.reject(t);
        }
    }
    attach(t, e, i, r) {
        r === void 0 && (r = !0);
        try {
            const s = this,
                o = s.registry.get(t).component,
                a = new o(s, e, Us({}, s.registry.get(t).options, i));
            (s.store.has(t) || s.store.set(t, new Set()), s.store.get(t).add(a), (a._namespace = t));
            const l = (function () {
                if (r) return Promise.resolve(s.executeInstance(a, 'init')).then(function () {});
            })();
            return Promise.resolve(
                l && l.then
                    ? l.then(function () {
                          return a;
                      })
                    : a,
            );
        } catch (s) {
            return Promise.reject(s);
        }
    }
    detach(t, e) {
        e === void 0 && (e = !0);
        try {
            const i = this;
            i.store.get(t._namespace).delete(t);
            const r = (function () {
                if (e) return Promise.resolve(i.executeInstance(t, 'destroy')).then(function () {});
            })();
            return Promise.resolve(
                r && r.then
                    ? r.then(function () {
                          return t;
                      })
                    : t,
            );
        } catch (i) {
            return Promise.reject(i);
        }
    }
    define(t, e, i, r) {
        (this.registry.set(t, {assign: i, component: e, options: r}),
            i
                ? this.queryAll(i).forEach((o) => {
                      this.attach(t, o, null, this.isFullyLoaded);
                  })
                : this.attach(t, null, null, this.isFullyLoaded));
    }
    defineAll(t) {
        t.forEach((e) => {
            this.define(e.namespace, e.component, e.assign, e.options);
        });
    }
    get(t, e) {
        e === void 0 && (e = 0);
        const i = this.store.get(t);
        return i ? [...i][e] : null;
    }
    getAll(t) {
        return this.store.get(t);
    }
    find(t, e, i) {
        i === void 0 && (i = 0);
        const r = this.findAll(t, e);
        return r ? r[i] : null;
    }
    findAll(t, e) {
        const i = e ? [this.store.get(e) || []] : this.store,
            r = [];
        return (
            i.forEach((s) => {
                s.forEach((o) => {
                    o.el && (typeof t == 'string' ? o.el.matches(t) : o.el === t) && r.push(o);
                });
            }),
            r
        );
    }
    query(t) {
        return typeof t == 'string' ? document.querySelector(t) : typeof t == 'object' ? t : null;
    }
    queryAll(t) {
        return typeof t == 'string' ? Array.from(document.querySelectorAll(t)) : typeof t == 'object' ? t : [];
    }
}
class oe extends Na {
    constructor(t, e, i) {
        (super(), (this.app = t), (this.el = e), (this.options = i), (this._namespace = null), (this._executors = {}));
    }
    onInit() {
        return Promise.resolve();
    }
    onRefresh() {
        return Promise.resolve();
    }
    onEnter() {
        return Promise.resolve();
    }
    onComplete() {
        return Promise.resolve();
    }
    onLeave() {
        return Promise.resolve();
    }
    onDestroy() {
        return Promise.resolve();
    }
    onLoaded() {
        return Promise.resolve();
    }
}
/*!
 * Bona
 * #/
 *
 * @version 1.1.0
 * @author Cuberto, Artem Dordzhiev (Draft)
 */ const ae = new bu();
function ni(n) {
    if (n === void 0) throw new ReferenceError("this hasn't been initialised - super() hasn't been called");
    return n;
}
function Ia(n, t) {
    ((n.prototype = Object.create(t.prototype)), (n.prototype.constructor = n), (n.__proto__ = t));
}
/*!
 * GSAP 3.13.0
 * https://gsap.com
 *
 * @license Copyright 2008-2025, GreenSock. All rights reserved.
 * Subject to the terms at https://gsap.com/standard-license
 * @author: Jack Doyle, jack@greensock.com
 */ var Ce = {autoSleep: 120, force3D: 'auto', nullTargetWarn: 1, units: {lineHeight: ''}},
    Er = {duration: 0.5, overwrite: !1, delay: 0},
    lo,
    Wt,
    ht,
    Re = 1e8,
    nt = 1 / Re,
    Mn = Math.PI * 2,
    xu = Mn / 4,
    Tu = 0,
    Ba = Math.sqrt,
    Eu = Math.cos,
    Cu = Math.sin,
    Ft = function (t) {
        return typeof t == 'string';
    },
    gt = function (t) {
        return typeof t == 'function';
    },
    ci = function (t) {
        return typeof t == 'number';
    },
    uo = function (t) {
        return typeof t > 'u';
    },
    Je = function (t) {
        return typeof t == 'object';
    },
    ce = function (t) {
        return t !== !1;
    },
    ho = function () {
        return typeof window < 'u';
    },
    ws = function (t) {
        return gt(t) || Ft(t);
    },
    Wa = (typeof ArrayBuffer == 'function' && ArrayBuffer.isView) || function () {},
    Kt = Array.isArray,
    Dn = /(?:-?\.?\d|\.)+/gi,
    Ya = /[-+=.]*\d+[.e\-+]*\d*[e\-+]*\d*/g,
    gr = /[-+=.]*\d+[.e-]*\d*[a-z%]*/g,
    pn = /[-+=.]*\d+\.?\d*(?:e-|e\+)?\d*/gi,
    qa = /[+-]=-?[.\d]+/,
    Xa = /[^,'"\[\]\s]+/gi,
    ku = /^[+\-=e\s\d]*\d+[.\d]*([a-z]*|%)\s*$/i,
    ft,
    $e,
    Rn,
    co,
    ke = {},
    Gs = {},
    Va,
    Ha = function (t) {
        return (Gs = Cr(t, ke)) && _e;
    },
    fo = function (t, e) {
        return console.warn('Invalid property', t, 'set to', e, 'Missing plugin? gsap.registerPlugin()');
    },
    ns = function (t, e) {
        return !e && console.warn(t);
    },
    $a = function (t, e) {
        return (t && (ke[t] = e) && Gs && (Gs[t] = e)) || ke;
    },
    os = function () {
        return 0;
    },
    Pu = {suppressEvents: !0, isStart: !0, kill: !1},
    Fs = {suppressEvents: !0, kill: !1},
    Ou = {suppressEvents: !0},
    po = {},
    ki = [],
    Ln = {},
    Ua,
    Se = {},
    _n = {},
    Wo = 30,
    zs = [],
    _o = '',
    go = function (t) {
        var e = t[0],
            i,
            r;
        if ((Je(e) || gt(e) || (t = [t]), !(i = (e._gsap || {}).harness))) {
            for (r = zs.length; r-- && !zs[r].targetTest(e); );
            i = zs[r];
        }
        for (r = t.length; r--; ) (t[r] && (t[r]._gsap || (t[r]._gsap = new ml(t[r], i)))) || t.splice(r, 1);
        return t;
    },
    Ui = function (t) {
        return t._gsap || go(Le(t))[0]._gsap;
    },
    Ga = function (t, e, i) {
        return (i = t[e]) && gt(i) ? t[e]() : (uo(i) && t.getAttribute && t.getAttribute(e)) || i;
    },
    fe = function (t, e) {
        return (t = t.split(',')).forEach(e) || t;
    },
    wt = function (t) {
        return Math.round(t * 1e5) / 1e5 || 0;
    },
    Ct = function (t) {
        return Math.round(t * 1e7) / 1e7 || 0;
    },
    vr = function (t, e) {
        var i = e.charAt(0),
            r = parseFloat(e.substr(2));
        return ((t = parseFloat(t)), i === '+' ? t + r : i === '-' ? t - r : i === '*' ? t * r : t / r);
    },
    Au = function (t, e) {
        for (var i = e.length, r = 0; t.indexOf(e[r]) < 0 && ++r < i; );
        return r < i;
    },
    js = function () {
        var t = ki.length,
            e = ki.slice(0),
            i,
            r;
        for (Ln = {}, ki.length = 0, i = 0; i < t; i++)
            ((r = e[i]), r && r._lazy && (r.render(r._lazy[0], r._lazy[1], !0)._lazy = 0));
    },
    mo = function (t) {
        return !!(t._initted || t._startAt || t.add);
    },
    ja = function (t, e, i, r) {
        (ki.length && !Wt && js(), t.render(e, i, !!(Wt && e < 0 && mo(t))), ki.length && !Wt && js());
    },
    Ka = function (t) {
        var e = parseFloat(t);
        return (e || e === 0) && (t + '').match(Xa).length < 2 ? e : Ft(t) ? t.trim() : t;
    },
    Qa = function (t) {
        return t;
    },
    Pe = function (t, e) {
        for (var i in e) i in t || (t[i] = e[i]);
        return t;
    },
    Mu = function (t) {
        return function (e, i) {
            for (var r in i) r in e || (r === 'duration' && t) || r === 'ease' || (e[r] = i[r]);
        };
    },
    Cr = function (t, e) {
        for (var i in e) t[i] = e[i];
        return t;
    },
    Yo = function n(t, e) {
        for (var i in e)
            i !== '__proto__' &&
                i !== 'constructor' &&
                i !== 'prototype' &&
                (t[i] = Je(e[i]) ? n(t[i] || (t[i] = {}), e[i]) : e[i]);
        return t;
    },
    Ks = function (t, e) {
        var i = {},
            r;
        for (r in t) r in e || (i[r] = t[r]);
        return i;
    },
    Ur = function (t) {
        var e = t.parent || ft,
            i = t.keyframes ? Mu(Kt(t.keyframes)) : Pe;
        if (ce(t.inherit)) for (; e; ) (i(t, e.vars.defaults), (e = e.parent || e._dp));
        return t;
    },
    Du = function (t, e) {
        for (var i = t.length, r = i === e.length; r && i-- && t[i] === e[i]; );
        return i < 0;
    },
    Za = function (t, e, i, r, s) {
        var o = t[r],
            a;
        if (s) for (a = e[s]; o && o[s] > a; ) o = o._prev;
        return (
            o ? ((e._next = o._next), (o._next = e)) : ((e._next = t[i]), (t[i] = e)),
            e._next ? (e._next._prev = e) : (t[r] = e),
            (e._prev = o),
            (e.parent = e._dp = t),
            e
        );
    },
    un = function (t, e, i, r) {
        (i === void 0 && (i = '_first'), r === void 0 && (r = '_last'));
        var s = e._prev,
            o = e._next;
        (s ? (s._next = o) : t[i] === e && (t[i] = o),
            o ? (o._prev = s) : t[r] === e && (t[r] = s),
            (e._next = e._prev = e.parent = null));
    },
    Ai = function (t, e) {
        (t.parent && (!e || t.parent.autoRemoveChildren) && t.parent.remove && t.parent.remove(t), (t._act = 0));
    },
    Gi = function (t, e) {
        if (t && (!e || e._end > t._dur || e._start < 0)) for (var i = t; i; ) ((i._dirty = 1), (i = i.parent));
        return t;
    },
    Ru = function (t) {
        for (var e = t.parent; e && e.parent; ) ((e._dirty = 1), e.totalDuration(), (e = e.parent));
        return t;
    },
    Fn = function (t, e, i, r) {
        return (
            t._startAt &&
            (Wt ? t._startAt.revert(Fs) : (t.vars.immediateRender && !t.vars.autoRevert) || t._startAt.render(e, !0, r))
        );
    },
    Lu = function n(t) {
        return !t || (t._ts && n(t.parent));
    },
    qo = function (t) {
        return t._repeat ? kr(t._tTime, (t = t.duration() + t._rDelay)) * t : 0;
    },
    kr = function (t, e) {
        var i = Math.floor((t = Ct(t / e)));
        return t && i === t ? i - 1 : i;
    },
    Qs = function (t, e) {
        return (t - e._start) * e._ts + (e._ts >= 0 ? 0 : e._dirty ? e.totalDuration() : e._tDur);
    },
    hn = function (t) {
        return (t._end = Ct(t._start + (t._tDur / Math.abs(t._ts || t._rts || nt) || 0)));
    },
    cn = function (t, e) {
        var i = t._dp;
        return (
            i &&
                i.smoothChildTiming &&
                t._ts &&
                ((t._start = Ct(
                    i._time - (t._ts > 0 ? e / t._ts : ((t._dirty ? t.totalDuration() : t._tDur) - e) / -t._ts),
                )),
                hn(t),
                i._dirty || Gi(i, t)),
            t
        );
    },
    Ja = function (t, e) {
        var i;
        if (
            ((e._time || (!e._dur && e._initted) || (e._start < t._time && (e._dur || !e.add))) &&
                ((i = Qs(t.rawTime(), e)), (!e._dur || _s(0, e.totalDuration(), i) - e._tTime > nt) && e.render(i, !0)),
            Gi(t, e)._dp && t._initted && t._time >= t._dur && t._ts)
        ) {
            if (t._dur < t.duration()) for (i = t; i._dp; ) (i.rawTime() >= 0 && i.totalTime(i._tTime), (i = i._dp));
            t._zTime = -nt;
        }
    },
    Ge = function (t, e, i, r) {
        return (
            e.parent && Ai(e),
            (e._start = Ct((ci(i) ? i : i || t !== ft ? Ae(t, i, e) : t._time) + e._delay)),
            (e._end = Ct(e._start + (e.totalDuration() / Math.abs(e.timeScale()) || 0))),
            Za(t, e, '_first', '_last', t._sort ? '_start' : 0),
            zn(e) || (t._recent = e),
            r || Ja(t, e),
            t._ts < 0 && cn(t, t._tTime),
            t
        );
    },
    tl = function (t, e) {
        return (ke.ScrollTrigger || fo('scrollTrigger', e)) && ke.ScrollTrigger.create(e, t);
    },
    el = function (t, e, i, r, s) {
        if ((vo(t, e, s), !t._initted)) return 1;
        if (!i && t._pt && !Wt && ((t._dur && t.vars.lazy !== !1) || (!t._dur && t.vars.lazy)) && Ua !== xe.frame)
            return (ki.push(t), (t._lazy = [s, r]), 1);
    },
    Fu = function n(t) {
        var e = t.parent;
        return e && e._ts && e._initted && !e._lock && (e.rawTime() < 0 || n(e));
    },
    zn = function (t) {
        var e = t.data;
        return e === 'isFromStart' || e === 'isStart';
    },
    zu = function (t, e, i, r) {
        var s = t.ratio,
            o =
                e < 0 ||
                (!e && ((!t._start && Fu(t) && !(!t._initted && zn(t))) || ((t._ts < 0 || t._dp._ts < 0) && !zn(t))))
                    ? 0
                    : 1,
            a = t._rDelay,
            l = 0,
            u,
            h,
            f;
        if (
            (a &&
                t._repeat &&
                ((l = _s(0, t._tDur, e)),
                (h = kr(l, a)),
                t._yoyo && h & 1 && (o = 1 - o),
                h !== kr(t._tTime, a) && ((s = 1 - o), t.vars.repeatRefresh && t._initted && t.invalidate())),
            o !== s || Wt || r || t._zTime === nt || (!e && t._zTime))
        ) {
            if (!t._initted && el(t, e, r, i, l)) return;
            for (
                f = t._zTime,
                    t._zTime = e || (i ? nt : 0),
                    i || (i = e && !f),
                    t.ratio = o,
                    t._from && (o = 1 - o),
                    t._time = 0,
                    t._tTime = l,
                    u = t._pt;
                u;

            )
                (u.r(o, u.d), (u = u._next));
            (e < 0 && Fn(t, e, i, !0),
                t._onUpdate && !i && Ee(t, 'onUpdate'),
                l && t._repeat && !i && t.parent && Ee(t, 'onRepeat'),
                (e >= t._tDur || e < 0) &&
                    t.ratio === o &&
                    (o && Ai(t, 1),
                    !i && !Wt && (Ee(t, o ? 'onComplete' : 'onReverseComplete', !0), t._prom && t._prom())));
        } else t._zTime || (t._zTime = e);
    },
    Nu = function (t, e, i) {
        var r;
        if (i > e)
            for (r = t._first; r && r._start <= i; ) {
                if (r.data === 'isPause' && r._start > e) return r;
                r = r._next;
            }
        else
            for (r = t._last; r && r._start >= i; ) {
                if (r.data === 'isPause' && r._start < e) return r;
                r = r._prev;
            }
    },
    Pr = function (t, e, i, r) {
        var s = t._repeat,
            o = Ct(e) || 0,
            a = t._tTime / t._tDur;
        return (
            a && !r && (t._time *= o / t._dur),
            (t._dur = o),
            (t._tDur = s ? (s < 0 ? 1e10 : Ct(o * (s + 1) + t._rDelay * s)) : o),
            a > 0 && !r && cn(t, (t._tTime = t._tDur * a)),
            t.parent && hn(t),
            i || Gi(t.parent, t),
            t
        );
    },
    Xo = function (t) {
        return t instanceof se ? Gi(t) : Pr(t, t._dur);
    },
    Iu = {_start: 0, endTime: os, totalDuration: os},
    Ae = function n(t, e, i) {
        var r = t.labels,
            s = t._recent || Iu,
            o = t.duration() >= Re ? s.endTime(!1) : t._dur,
            a,
            l,
            u;
        return Ft(e) && (isNaN(e) || e in r)
            ? ((l = e.charAt(0)),
              (u = e.substr(-1) === '%'),
              (a = e.indexOf('=')),
              l === '<' || l === '>'
                  ? (a >= 0 && (e = e.replace(/=/, '')),
                    (l === '<' ? s._start : s.endTime(s._repeat >= 0)) +
                        (parseFloat(e.substr(1)) || 0) * (u ? (a < 0 ? s : i).totalDuration() / 100 : 1))
                  : a < 0
                    ? (e in r || (r[e] = o), r[e])
                    : ((l = parseFloat(e.charAt(a - 1) + e.substr(a + 1))),
                      u && i && (l = (l / 100) * (Kt(i) ? i[0] : i).totalDuration()),
                      a > 1 ? n(t, e.substr(0, a - 1), i) + l : o + l))
            : e == null
              ? o
              : +e;
    },
    Gr = function (t, e, i) {
        var r = ci(e[1]),
            s = (r ? 2 : 1) + (t < 2 ? 0 : 1),
            o = e[s],
            a,
            l;
        if ((r && (o.duration = e[1]), (o.parent = i), t)) {
            for (a = o, l = i; l && !('immediateRender' in a); )
                ((a = l.vars.defaults || {}), (l = ce(l.vars.inherit) && l.parent));
            ((o.immediateRender = ce(a.immediateRender)), t < 2 ? (o.runBackwards = 1) : (o.startAt = e[s - 1]));
        }
        return new Et(e[0], o, e[s + 1]);
    },
    Ri = function (t, e) {
        return t || t === 0 ? e(t) : e;
    },
    _s = function (t, e, i) {
        return i < t ? t : i > e ? e : i;
    },
    Gt = function (t, e) {
        return !Ft(t) || !(e = ku.exec(t)) ? '' : e[1];
    },
    Bu = function (t, e, i) {
        return Ri(i, function (r) {
            return _s(t, e, r);
        });
    },
    Nn = [].slice,
    il = function (t, e) {
        return (
            t &&
            Je(t) &&
            'length' in t &&
            ((!e && !t.length) || (t.length - 1 in t && Je(t[0]))) &&
            !t.nodeType &&
            t !== $e
        );
    },
    Wu = function (t, e, i) {
        return (
            i === void 0 && (i = []),
            t.forEach(function (r) {
                var s;
                return (Ft(r) && !e) || il(r, 1) ? (s = i).push.apply(s, Le(r)) : i.push(r);
            }) || i
        );
    },
    Le = function (t, e, i) {
        return ht && !e && ht.selector
            ? ht.selector(t)
            : Ft(t) && !i && (Rn || !Or())
              ? Nn.call((e || co).querySelectorAll(t), 0)
              : Kt(t)
                ? Wu(t, i)
                : il(t)
                  ? Nn.call(t, 0)
                  : t
                    ? [t]
                    : [];
    },
    In = function (t) {
        return (
            (t = Le(t)[0] || ns('Invalid scope') || {}),
            function (e) {
                var i = t.current || t.nativeElement || t;
                return Le(e, i.querySelectorAll ? i : i === t ? ns('Invalid scope') || co.createElement('div') : t);
            }
        );
    },
    rl = function (t) {
        return t.sort(function () {
            return 0.5 - Math.random();
        });
    },
    sl = function (t) {
        if (gt(t)) return t;
        var e = Je(t) ? t : {each: t},
            i = ji(e.ease),
            r = e.from || 0,
            s = parseFloat(e.base) || 0,
            o = {},
            a = r > 0 && r < 1,
            l = isNaN(r) || a,
            u = e.axis,
            h = r,
            f = r;
        return (
            Ft(r) ? (h = f = {center: 0.5, edges: 0.5, end: 1}[r] || 0) : !a && l && ((h = r[0]), (f = r[1])),
            function (d, c, _) {
                var p = (_ || e).length,
                    m = o[p],
                    w,
                    b,
                    E,
                    v,
                    y,
                    T,
                    x,
                    C,
                    k;
                if (!m) {
                    if (((k = e.grid === 'auto' ? 0 : (e.grid || [1, Re])[1]), !k)) {
                        for (x = -Re; x < (x = _[k++].getBoundingClientRect().left) && k < p; );
                        k < p && k--;
                    }
                    for (
                        m = o[p] = [],
                            w = l ? Math.min(k, p) * h - 0.5 : r % k,
                            b = k === Re ? 0 : l ? (p * f) / k - 0.5 : (r / k) | 0,
                            x = 0,
                            C = Re,
                            T = 0;
                        T < p;
                        T++
                    )
                        ((E = (T % k) - w),
                            (v = b - ((T / k) | 0)),
                            (m[T] = y = u ? Math.abs(u === 'y' ? v : E) : Ba(E * E + v * v)),
                            y > x && (x = y),
                            y < C && (C = y));
                    (r === 'random' && rl(m),
                        (m.max = x - C),
                        (m.min = C),
                        (m.v = p =
                            (parseFloat(e.amount) ||
                                parseFloat(e.each) *
                                    (k > p ? p - 1 : u ? (u === 'y' ? p / k : k) : Math.max(k, p / k)) ||
                                0) * (r === 'edges' ? -1 : 1)),
                        (m.b = p < 0 ? s - p : s),
                        (m.u = Gt(e.amount || e.each) || 0),
                        (i = i && p < 0 ? pl(i) : i));
                }
                return ((p = (m[d] - m.min) / m.max || 0), Ct(m.b + (i ? i(p) : p) * m.v) + m.u);
            }
        );
    },
    Bn = function (t) {
        var e = Math.pow(10, ((t + '').split('.')[1] || '').length);
        return function (i) {
            var r = Ct(Math.round(parseFloat(i) / t) * t * e);
            return (r - (r % 1)) / e + (ci(i) ? 0 : Gt(i));
        };
    },
    nl = function (t, e) {
        var i = Kt(t),
            r,
            s;
        return (
            !i &&
                Je(t) &&
                ((r = i = t.radius || Re),
                t.values ? ((t = Le(t.values)), (s = !ci(t[0])) && (r *= r)) : (t = Bn(t.increment))),
            Ri(
                e,
                i
                    ? gt(t)
                        ? function (o) {
                              return ((s = t(o)), Math.abs(s - o) <= r ? s : o);
                          }
                        : function (o) {
                              for (
                                  var a = parseFloat(s ? o.x : o),
                                      l = parseFloat(s ? o.y : 0),
                                      u = Re,
                                      h = 0,
                                      f = t.length,
                                      d,
                                      c;
                                  f--;

                              )
                                  (s
                                      ? ((d = t[f].x - a), (c = t[f].y - l), (d = d * d + c * c))
                                      : (d = Math.abs(t[f] - a)),
                                      d < u && ((u = d), (h = f)));
                              return ((h = !r || u <= r ? t[h] : o), s || h === o || ci(o) ? h : h + Gt(o));
                          }
                    : Bn(t),
            )
        );
    },
    ol = function (t, e, i, r) {
        return Ri(Kt(t) ? !e : i === !0 ? !!(i = 0) : !r, function () {
            return Kt(t)
                ? t[~~(Math.random() * t.length)]
                : (i = i || 1e-5) &&
                      (r = i < 1 ? Math.pow(10, (i + '').length - 2) : 1) &&
                      Math.floor(Math.round((t - i / 2 + Math.random() * (e - t + i * 0.99)) / i) * i * r) / r;
        });
    },
    Yu = function () {
        for (var t = arguments.length, e = new Array(t), i = 0; i < t; i++) e[i] = arguments[i];
        return function (r) {
            return e.reduce(function (s, o) {
                return o(s);
            }, r);
        };
    },
    qu = function (t, e) {
        return function (i) {
            return t(parseFloat(i)) + (e || Gt(i));
        };
    },
    Xu = function (t, e, i) {
        return ll(t, e, 0, 1, i);
    },
    al = function (t, e, i) {
        return Ri(i, function (r) {
            return t[~~e(r)];
        });
    },
    Vu = function n(t, e, i) {
        var r = e - t;
        return Kt(t)
            ? al(t, n(0, t.length), e)
            : Ri(i, function (s) {
                  return ((r + ((s - t) % r)) % r) + t;
              });
    },
    Hu = function n(t, e, i) {
        var r = e - t,
            s = r * 2;
        return Kt(t)
            ? al(t, n(0, t.length - 1), e)
            : Ri(i, function (o) {
                  return ((o = (s + ((o - t) % s)) % s || 0), t + (o > r ? s - o : o));
              });
    },
    as = function (t) {
        for (var e = 0, i = '', r, s, o, a; ~(r = t.indexOf('random(', e)); )
            ((o = t.indexOf(')', r)),
                (a = t.charAt(r + 7) === '['),
                (s = t.substr(r + 7, o - r - 7).match(a ? Xa : Dn)),
                (i += t.substr(e, r - e) + ol(a ? s : +s[0], a ? 0 : +s[1], +s[2] || 1e-5)),
                (e = o + 1));
        return i + t.substr(e, t.length - e);
    },
    ll = function (t, e, i, r, s) {
        var o = e - t,
            a = r - i;
        return Ri(s, function (l) {
            return i + (((l - t) / o) * a || 0);
        });
    },
    $u = function n(t, e, i, r) {
        var s = isNaN(t + e)
            ? 0
            : function (c) {
                  return (1 - c) * t + c * e;
              };
        if (!s) {
            var o = Ft(t),
                a = {},
                l,
                u,
                h,
                f,
                d;
            if ((i === !0 && (r = 1) && (i = null), o)) ((t = {p: t}), (e = {p: e}));
            else if (Kt(t) && !Kt(e)) {
                for (h = [], f = t.length, d = f - 2, u = 1; u < f; u++) h.push(n(t[u - 1], t[u]));
                (f--,
                    (s = function (_) {
                        _ *= f;
                        var p = Math.min(d, ~~_);
                        return h[p](_ - p);
                    }),
                    (i = e));
            } else r || (t = Cr(Kt(t) ? [] : {}, t));
            if (!h) {
                for (l in e) yo.call(a, t, l, 'get', e[l]);
                s = function (_) {
                    return bo(_, a) || (o ? t.p : t);
                };
            }
        }
        return Ri(i, s);
    },
    Vo = function (t, e, i) {
        var r = t.labels,
            s = Re,
            o,
            a,
            l;
        for (o in r) ((a = r[o] - e), a < 0 == !!i && a && s > (a = Math.abs(a)) && ((l = o), (s = a)));
        return l;
    },
    Ee = function (t, e, i) {
        var r = t.vars,
            s = r[e],
            o = ht,
            a = t._ctx,
            l,
            u,
            h;
        if (s)
            return (
                (l = r[e + 'Params']),
                (u = r.callbackScope || t),
                i && ki.length && js(),
                a && (ht = a),
                (h = l ? s.apply(u, l) : s.call(u)),
                (ht = o),
                h
            );
    },
    Wr = function (t) {
        return (Ai(t), t.scrollTrigger && t.scrollTrigger.kill(!!Wt), t.progress() < 1 && Ee(t, 'onInterrupt'), t);
    },
    mr,
    ul = [],
    hl = function (t) {
        if (t)
            if (((t = (!t.name && t.default) || t), ho() || t.headless)) {
                var e = t.name,
                    i = gt(t),
                    r =
                        e && !i && t.init
                            ? function () {
                                  this._props = [];
                              }
                            : t,
                    s = {init: os, render: bo, add: yo, kill: lh, modifier: ah, rawVars: 0},
                    o = {targetTest: 0, get: 0, getSetter: So, aliases: {}, register: 0};
                if ((Or(), t !== r)) {
                    if (Se[e]) return;
                    (Pe(r, Pe(Ks(t, s), o)),
                        Cr(r.prototype, Cr(s, Ks(t, o))),
                        (Se[(r.prop = e)] = r),
                        t.targetTest && (zs.push(r), (po[e] = 1)),
                        (e = (e === 'css' ? 'CSS' : e.charAt(0).toUpperCase() + e.substr(1)) + 'Plugin'));
                }
                ($a(e, r), t.register && t.register(_e, r, de));
            } else ul.push(t);
    },
    st = 255,
    Yr = {
        aqua: [0, st, st],
        lime: [0, st, 0],
        silver: [192, 192, 192],
        black: [0, 0, 0],
        maroon: [128, 0, 0],
        teal: [0, 128, 128],
        blue: [0, 0, st],
        navy: [0, 0, 128],
        white: [st, st, st],
        olive: [128, 128, 0],
        yellow: [st, st, 0],
        orange: [st, 165, 0],
        gray: [128, 128, 128],
        purple: [128, 0, 128],
        green: [0, 128, 0],
        red: [st, 0, 0],
        pink: [st, 192, 203],
        cyan: [0, st, st],
        transparent: [st, st, st, 0],
    },
    gn = function (t, e, i) {
        return (
            (t += t < 0 ? 1 : t > 1 ? -1 : 0),
            ((t * 6 < 1 ? e + (i - e) * t * 6 : t < 0.5 ? i : t * 3 < 2 ? e + (i - e) * (2 / 3 - t) * 6 : e) * st +
                0.5) |
                0
        );
    },
    cl = function (t, e, i) {
        var r = t ? (ci(t) ? [t >> 16, (t >> 8) & st, t & st] : 0) : Yr.black,
            s,
            o,
            a,
            l,
            u,
            h,
            f,
            d,
            c,
            _;
        if (!r) {
            if ((t.substr(-1) === ',' && (t = t.substr(0, t.length - 1)), Yr[t])) r = Yr[t];
            else if (t.charAt(0) === '#') {
                if (
                    (t.length < 6 &&
                        ((s = t.charAt(1)),
                        (o = t.charAt(2)),
                        (a = t.charAt(3)),
                        (t = '#' + s + s + o + o + a + a + (t.length === 5 ? t.charAt(4) + t.charAt(4) : ''))),
                    t.length === 9)
                )
                    return (
                        (r = parseInt(t.substr(1, 6), 16)),
                        [r >> 16, (r >> 8) & st, r & st, parseInt(t.substr(7), 16) / 255]
                    );
                ((t = parseInt(t.substr(1), 16)), (r = [t >> 16, (t >> 8) & st, t & st]));
            } else if (t.substr(0, 3) === 'hsl') {
                if (((r = _ = t.match(Dn)), !e))
                    ((l = (+r[0] % 360) / 360),
                        (u = +r[1] / 100),
                        (h = +r[2] / 100),
                        (o = h <= 0.5 ? h * (u + 1) : h + u - h * u),
                        (s = h * 2 - o),
                        r.length > 3 && (r[3] *= 1),
                        (r[0] = gn(l + 1 / 3, s, o)),
                        (r[1] = gn(l, s, o)),
                        (r[2] = gn(l - 1 / 3, s, o)));
                else if (~t.indexOf('=')) return ((r = t.match(Ya)), i && r.length < 4 && (r[3] = 1), r);
            } else r = t.match(Dn) || Yr.transparent;
            r = r.map(Number);
        }
        return (
            e &&
                !_ &&
                ((s = r[0] / st),
                (o = r[1] / st),
                (a = r[2] / st),
                (f = Math.max(s, o, a)),
                (d = Math.min(s, o, a)),
                (h = (f + d) / 2),
                f === d
                    ? (l = u = 0)
                    : ((c = f - d),
                      (u = h > 0.5 ? c / (2 - f - d) : c / (f + d)),
                      (l = f === s ? (o - a) / c + (o < a ? 6 : 0) : f === o ? (a - s) / c + 2 : (s - o) / c + 4),
                      (l *= 60)),
                (r[0] = ~~(l + 0.5)),
                (r[1] = ~~(u * 100 + 0.5)),
                (r[2] = ~~(h * 100 + 0.5))),
            i && r.length < 4 && (r[3] = 1),
            r
        );
    },
    fl = function (t) {
        var e = [],
            i = [],
            r = -1;
        return (
            t.split(Pi).forEach(function (s) {
                var o = s.match(gr) || [];
                (e.push.apply(e, o), i.push((r += o.length + 1)));
            }),
            (e.c = i),
            e
        );
    },
    Ho = function (t, e, i) {
        var r = '',
            s = (t + r).match(Pi),
            o = e ? 'hsla(' : 'rgba(',
            a = 0,
            l,
            u,
            h,
            f;
        if (!s) return t;
        if (
            ((s = s.map(function (d) {
                return (d = cl(d, e, 1)) && o + (e ? d[0] + ',' + d[1] + '%,' + d[2] + '%,' + d[3] : d.join(',')) + ')';
            })),
            i && ((h = fl(t)), (l = i.c), l.join(r) !== h.c.join(r)))
        )
            for (u = t.replace(Pi, '1').split(gr), f = u.length - 1; a < f; a++)
                r += u[a] + (~l.indexOf(a) ? s.shift() || o + '0,0,0,0)' : (h.length ? h : s.length ? s : i).shift());
        if (!u) for (u = t.split(Pi), f = u.length - 1; a < f; a++) r += u[a] + s[a];
        return r + u[f];
    },
    Pi = (function () {
        var n = '(?:\\b(?:(?:rgb|rgba|hsl|hsla)\\(.+?\\))|\\B#(?:[0-9a-f]{3,4}){1,2}\\b',
            t;
        for (t in Yr) n += '|' + t + '\\b';
        return new RegExp(n + ')', 'gi');
    })(),
    Uu = /hsl[a]?\(/,
    dl = function (t) {
        var e = t.join(' '),
            i;
        if (((Pi.lastIndex = 0), Pi.test(e)))
            return ((i = Uu.test(e)), (t[1] = Ho(t[1], i)), (t[0] = Ho(t[0], i, fl(t[1]))), !0);
    },
    ls,
    xe = (function () {
        var n = Date.now,
            t = 500,
            e = 33,
            i = n(),
            r = i,
            s = 1e3 / 240,
            o = s,
            a = [],
            l,
            u,
            h,
            f,
            d,
            c,
            _ = function p(m) {
                var w = n() - r,
                    b = m === !0,
                    E,
                    v,
                    y,
                    T;
                if (
                    ((w > t || w < 0) && (i += w - e),
                    (r += w),
                    (y = r - i),
                    (E = y - o),
                    (E > 0 || b) &&
                        ((T = ++f.frame),
                        (d = y - f.time * 1e3),
                        (f.time = y = y / 1e3),
                        (o += E + (E >= s ? 4 : s - E)),
                        (v = 1)),
                    b || (l = u(p)),
                    v)
                )
                    for (c = 0; c < a.length; c++) a[c](y, d, T, m);
            };
        return (
            (f = {
                time: 0,
                frame: 0,
                tick: function () {
                    _(!0);
                },
                deltaRatio: function (m) {
                    return d / (1e3 / (m || 60));
                },
                wake: function () {
                    Va &&
                        (!Rn &&
                            ho() &&
                            (($e = Rn = window),
                            (co = $e.document || {}),
                            (ke.gsap = _e),
                            ($e.gsapVersions || ($e.gsapVersions = [])).push(_e.version),
                            Ha(Gs || $e.GreenSockGlobals || (!$e.gsap && $e) || {}),
                            ul.forEach(hl)),
                        (h = typeof requestAnimationFrame < 'u' && requestAnimationFrame),
                        l && f.sleep(),
                        (u =
                            h ||
                            function (m) {
                                return setTimeout(m, (o - f.time * 1e3 + 1) | 0);
                            }),
                        (ls = 1),
                        _(2));
                },
                sleep: function () {
                    ((h ? cancelAnimationFrame : clearTimeout)(l), (ls = 0), (u = os));
                },
                lagSmoothing: function (m, w) {
                    ((t = m || 1 / 0), (e = Math.min(w || 33, t)));
                },
                fps: function (m) {
                    ((s = 1e3 / (m || 240)), (o = f.time * 1e3 + s));
                },
                add: function (m, w, b) {
                    var E = w
                        ? function (v, y, T, x) {
                              (m(v, y, T, x), f.remove(E));
                          }
                        : m;
                    return (f.remove(m), a[b ? 'unshift' : 'push'](E), Or(), E);
                },
                remove: function (m, w) {
                    ~(w = a.indexOf(m)) && a.splice(w, 1) && c >= w && c--;
                },
                _listeners: a,
            }),
            f
        );
    })(),
    Or = function () {
        return !ls && xe.wake();
    },
    Z = {},
    Gu = /^[\d.\-M][\d.\-,\s]/,
    ju = /["']/g,
    Ku = function (t) {
        for (var e = {}, i = t.substr(1, t.length - 3).split(':'), r = i[0], s = 1, o = i.length, a, l, u; s < o; s++)
            ((l = i[s]),
                (a = s !== o - 1 ? l.lastIndexOf(',') : l.length),
                (u = l.substr(0, a)),
                (e[r] = isNaN(u) ? u.replace(ju, '').trim() : +u),
                (r = l.substr(a + 1).trim()));
        return e;
    },
    Qu = function (t) {
        var e = t.indexOf('(') + 1,
            i = t.indexOf(')'),
            r = t.indexOf('(', e);
        return t.substring(e, ~r && r < i ? t.indexOf(')', i + 1) : i);
    },
    Zu = function (t) {
        var e = (t + '').split('('),
            i = Z[e[0]];
        return i && e.length > 1 && i.config
            ? i.config.apply(null, ~t.indexOf('{') ? [Ku(e[1])] : Qu(t).split(',').map(Ka))
            : Z._CE && Gu.test(t)
              ? Z._CE('', t)
              : i;
    },
    pl = function (t) {
        return function (e) {
            return 1 - t(1 - e);
        };
    },
    _l = function n(t, e) {
        for (var i = t._first, r; i; )
            (i instanceof se
                ? n(i, e)
                : i.vars.yoyoEase &&
                  (!i._yoyo || !i._repeat) &&
                  i._yoyo !== e &&
                  (i.timeline
                      ? n(i.timeline, e)
                      : ((r = i._ease), (i._ease = i._yEase), (i._yEase = r), (i._yoyo = e))),
                (i = i._next));
    },
    ji = function (t, e) {
        return (t && (gt(t) ? t : Z[t] || Zu(t))) || e;
    },
    nr = function (t, e, i, r) {
        (i === void 0 &&
            (i = function (l) {
                return 1 - e(1 - l);
            }),
            r === void 0 &&
                (r = function (l) {
                    return l < 0.5 ? e(l * 2) / 2 : 1 - e((1 - l) * 2) / 2;
                }));
        var s = {easeIn: e, easeOut: i, easeInOut: r},
            o;
        return (
            fe(t, function (a) {
                ((Z[a] = ke[a] = s), (Z[(o = a.toLowerCase())] = i));
                for (var l in s)
                    Z[o + (l === 'easeIn' ? '.in' : l === 'easeOut' ? '.out' : '.inOut')] = Z[a + '.' + l] = s[l];
            }),
            s
        );
    },
    gl = function (t) {
        return function (e) {
            return e < 0.5 ? (1 - t(1 - e * 2)) / 2 : 0.5 + t((e - 0.5) * 2) / 2;
        };
    },
    mn = function n(t, e, i) {
        var r = e >= 1 ? e : 1,
            s = (i || (t ? 0.3 : 0.45)) / (e < 1 ? e : 1),
            o = (s / Mn) * (Math.asin(1 / r) || 0),
            a = function (h) {
                return h === 1 ? 1 : r * Math.pow(2, -10 * h) * Cu((h - o) * s) + 1;
            },
            l =
                t === 'out'
                    ? a
                    : t === 'in'
                      ? function (u) {
                            return 1 - a(1 - u);
                        }
                      : gl(a);
        return (
            (s = Mn / s),
            (l.config = function (u, h) {
                return n(t, u, h);
            }),
            l
        );
    },
    yn = function n(t, e) {
        e === void 0 && (e = 1.70158);
        var i = function (o) {
                return o ? --o * o * ((e + 1) * o + e) + 1 : 0;
            },
            r =
                t === 'out'
                    ? i
                    : t === 'in'
                      ? function (s) {
                            return 1 - i(1 - s);
                        }
                      : gl(i);
        return (
            (r.config = function (s) {
                return n(t, s);
            }),
            r
        );
    };
fe('Linear,Quad,Cubic,Quart,Quint,Strong', function (n, t) {
    var e = t < 5 ? t + 1 : t;
    nr(
        n + ',Power' + (e - 1),
        t
            ? function (i) {
                  return Math.pow(i, e);
              }
            : function (i) {
                  return i;
              },
        function (i) {
            return 1 - Math.pow(1 - i, e);
        },
        function (i) {
            return i < 0.5 ? Math.pow(i * 2, e) / 2 : 1 - Math.pow((1 - i) * 2, e) / 2;
        },
    );
});
Z.Linear.easeNone = Z.none = Z.Linear.easeIn;
nr('Elastic', mn('in'), mn('out'), mn());
(function (n, t) {
    var e = 1 / t,
        i = 2 * e,
        r = 2.5 * e,
        s = function (a) {
            return a < e
                ? n * a * a
                : a < i
                  ? n * Math.pow(a - 1.5 / t, 2) + 0.75
                  : a < r
                    ? n * (a -= 2.25 / t) * a + 0.9375
                    : n * Math.pow(a - 2.625 / t, 2) + 0.984375;
        };
    nr(
        'Bounce',
        function (o) {
            return 1 - s(1 - o);
        },
        s,
    );
})(7.5625, 2.75);
nr('Expo', function (n) {
    return Math.pow(2, 10 * (n - 1)) * n + n * n * n * n * n * n * (1 - n);
});
nr('Circ', function (n) {
    return -(Ba(1 - n * n) - 1);
});
nr('Sine', function (n) {
    return n === 1 ? 1 : -Eu(n * xu) + 1;
});
nr('Back', yn('in'), yn('out'), yn());
Z.SteppedEase =
    Z.steps =
    ke.SteppedEase =
        {
            config: function (t, e) {
                t === void 0 && (t = 1);
                var i = 1 / t,
                    r = t + (e ? 0 : 1),
                    s = e ? 1 : 0,
                    o = 1 - nt;
                return function (a) {
                    return (((r * _s(0, o, a)) | 0) + s) * i;
                };
            },
        };
Er.ease = Z['quad.out'];
fe('onComplete,onUpdate,onStart,onRepeat,onReverseComplete,onInterrupt', function (n) {
    return (_o += n + ',' + n + 'Params,');
});
var ml = function (t, e) {
        ((this.id = Tu++),
            (t._gsap = this),
            (this.target = t),
            (this.harness = e),
            (this.get = e ? e.get : Ga),
            (this.set = e ? e.getSetter : So));
    },
    us = (function () {
        function n(e) {
            ((this.vars = e),
                (this._delay = +e.delay || 0),
                (this._repeat = e.repeat === 1 / 0 ? -2 : e.repeat || 0) &&
                    ((this._rDelay = e.repeatDelay || 0), (this._yoyo = !!e.yoyo || !!e.yoyoEase)),
                (this._ts = 1),
                Pr(this, +e.duration, 1, 1),
                (this.data = e.data),
                ht && ((this._ctx = ht), ht.data.push(this)),
                ls || xe.wake());
        }
        var t = n.prototype;
        return (
            (t.delay = function (i) {
                return i || i === 0
                    ? (this.parent && this.parent.smoothChildTiming && this.startTime(this._start + i - this._delay),
                      (this._delay = i),
                      this)
                    : this._delay;
            }),
            (t.duration = function (i) {
                return arguments.length
                    ? this.totalDuration(this._repeat > 0 ? i + (i + this._rDelay) * this._repeat : i)
                    : this.totalDuration() && this._dur;
            }),
            (t.totalDuration = function (i) {
                return arguments.length
                    ? ((this._dirty = 0),
                      Pr(this, this._repeat < 0 ? i : (i - this._repeat * this._rDelay) / (this._repeat + 1)))
                    : this._tDur;
            }),
            (t.totalTime = function (i, r) {
                if ((Or(), !arguments.length)) return this._tTime;
                var s = this._dp;
                if (s && s.smoothChildTiming && this._ts) {
                    for (cn(this, i), !s._dp || s.parent || Ja(s, this); s && s.parent; )
                        (s.parent._time !==
                            s._start + (s._ts >= 0 ? s._tTime / s._ts : (s.totalDuration() - s._tTime) / -s._ts) &&
                            s.totalTime(s._tTime, !0),
                            (s = s.parent));
                    !this.parent &&
                        this._dp.autoRemoveChildren &&
                        ((this._ts > 0 && i < this._tDur) || (this._ts < 0 && i > 0) || (!this._tDur && !i)) &&
                        Ge(this._dp, this, this._start - this._delay);
                }
                return (
                    (this._tTime !== i ||
                        (!this._dur && !r) ||
                        (this._initted && Math.abs(this._zTime) === nt) ||
                        (!i && !this._initted && (this.add || this._ptLookup))) &&
                        (this._ts || (this._pTime = i), ja(this, i, r)),
                    this
                );
            }),
            (t.time = function (i, r) {
                return arguments.length
                    ? this.totalTime(
                          Math.min(this.totalDuration(), i + qo(this)) % (this._dur + this._rDelay) ||
                              (i ? this._dur : 0),
                          r,
                      )
                    : this._time;
            }),
            (t.totalProgress = function (i, r) {
                return arguments.length
                    ? this.totalTime(this.totalDuration() * i, r)
                    : this.totalDuration()
                      ? Math.min(1, this._tTime / this._tDur)
                      : this.rawTime() >= 0 && this._initted
                        ? 1
                        : 0;
            }),
            (t.progress = function (i, r) {
                return arguments.length
                    ? this.totalTime(
                          this.duration() * (this._yoyo && !(this.iteration() & 1) ? 1 - i : i) + qo(this),
                          r,
                      )
                    : this.duration()
                      ? Math.min(1, this._time / this._dur)
                      : this.rawTime() > 0
                        ? 1
                        : 0;
            }),
            (t.iteration = function (i, r) {
                var s = this.duration() + this._rDelay;
                return arguments.length
                    ? this.totalTime(this._time + (i - 1) * s, r)
                    : this._repeat
                      ? kr(this._tTime, s) + 1
                      : 1;
            }),
            (t.timeScale = function (i, r) {
                if (!arguments.length) return this._rts === -nt ? 0 : this._rts;
                if (this._rts === i) return this;
                var s = this.parent && this._ts ? Qs(this.parent._time, this) : this._tTime;
                return (
                    (this._rts = +i || 0),
                    (this._ts = this._ps || i === -nt ? 0 : this._rts),
                    this.totalTime(_s(-Math.abs(this._delay), this.totalDuration(), s), r !== !1),
                    hn(this),
                    Ru(this)
                );
            }),
            (t.paused = function (i) {
                return arguments.length
                    ? (this._ps !== i &&
                          ((this._ps = i),
                          i
                              ? ((this._pTime = this._tTime || Math.max(-this._delay, this.rawTime())),
                                (this._ts = this._act = 0))
                              : (Or(),
                                (this._ts = this._rts),
                                this.totalTime(
                                    this.parent && !this.parent.smoothChildTiming
                                        ? this.rawTime()
                                        : this._tTime || this._pTime,
                                    this.progress() === 1 && Math.abs(this._zTime) !== nt && (this._tTime -= nt),
                                ))),
                      this)
                    : this._ps;
            }),
            (t.startTime = function (i) {
                if (arguments.length) {
                    this._start = i;
                    var r = this.parent || this._dp;
                    return (r && (r._sort || !this.parent) && Ge(r, this, i - this._delay), this);
                }
                return this._start;
            }),
            (t.endTime = function (i) {
                return this._start + (ce(i) ? this.totalDuration() : this.duration()) / Math.abs(this._ts || 1);
            }),
            (t.rawTime = function (i) {
                var r = this.parent || this._dp;
                return r
                    ? i && (!this._ts || (this._repeat && this._time && this.totalProgress() < 1))
                        ? this._tTime % (this._dur + this._rDelay)
                        : this._ts
                          ? Qs(r.rawTime(i), this)
                          : this._tTime
                    : this._tTime;
            }),
            (t.revert = function (i) {
                i === void 0 && (i = Ou);
                var r = Wt;
                return (
                    (Wt = i),
                    mo(this) && (this.timeline && this.timeline.revert(i), this.totalTime(-0.01, i.suppressEvents)),
                    this.data !== 'nested' && i.kill !== !1 && this.kill(),
                    (Wt = r),
                    this
                );
            }),
            (t.globalTime = function (i) {
                for (var r = this, s = arguments.length ? i : r.rawTime(); r; )
                    ((s = r._start + s / (Math.abs(r._ts) || 1)), (r = r._dp));
                return !this.parent && this._sat ? this._sat.globalTime(i) : s;
            }),
            (t.repeat = function (i) {
                return arguments.length
                    ? ((this._repeat = i === 1 / 0 ? -2 : i), Xo(this))
                    : this._repeat === -2
                      ? 1 / 0
                      : this._repeat;
            }),
            (t.repeatDelay = function (i) {
                if (arguments.length) {
                    var r = this._time;
                    return ((this._rDelay = i), Xo(this), r ? this.time(r) : this);
                }
                return this._rDelay;
            }),
            (t.yoyo = function (i) {
                return arguments.length ? ((this._yoyo = i), this) : this._yoyo;
            }),
            (t.seek = function (i, r) {
                return this.totalTime(Ae(this, i), ce(r));
            }),
            (t.restart = function (i, r) {
                return (this.play().totalTime(i ? -this._delay : 0, ce(r)), this._dur || (this._zTime = -nt), this);
            }),
            (t.play = function (i, r) {
                return (i != null && this.seek(i, r), this.reversed(!1).paused(!1));
            }),
            (t.reverse = function (i, r) {
                return (i != null && this.seek(i || this.totalDuration(), r), this.reversed(!0).paused(!1));
            }),
            (t.pause = function (i, r) {
                return (i != null && this.seek(i, r), this.paused(!0));
            }),
            (t.resume = function () {
                return this.paused(!1);
            }),
            (t.reversed = function (i) {
                return arguments.length
                    ? (!!i !== this.reversed() && this.timeScale(-this._rts || (i ? -nt : 0)), this)
                    : this._rts < 0;
            }),
            (t.invalidate = function () {
                return ((this._initted = this._act = 0), (this._zTime = -nt), this);
            }),
            (t.isActive = function () {
                var i = this.parent || this._dp,
                    r = this._start,
                    s;
                return !!(
                    !i ||
                    (this._ts && this._initted && i.isActive() && (s = i.rawTime(!0)) >= r && s < this.endTime(!0) - nt)
                );
            }),
            (t.eventCallback = function (i, r, s) {
                var o = this.vars;
                return arguments.length > 1
                    ? (r
                          ? ((o[i] = r), s && (o[i + 'Params'] = s), i === 'onUpdate' && (this._onUpdate = r))
                          : delete o[i],
                      this)
                    : o[i];
            }),
            (t.then = function (i) {
                var r = this;
                return new Promise(function (s) {
                    var o = gt(i) ? i : Qa,
                        a = function () {
                            var u = r.then;
                            ((r.then = null),
                                gt(o) && (o = o(r)) && (o.then || o === r) && (r.then = u),
                                s(o),
                                (r.then = u));
                        };
                    (r._initted && r.totalProgress() === 1 && r._ts >= 0) || (!r._tTime && r._ts < 0)
                        ? a()
                        : (r._prom = a);
                });
            }),
            (t.kill = function () {
                Wr(this);
            }),
            n
        );
    })();
Pe(us.prototype, {
    _time: 0,
    _start: 0,
    _end: 0,
    _tTime: 0,
    _tDur: 0,
    _dirty: 0,
    _repeat: 0,
    _yoyo: !1,
    parent: null,
    _initted: !1,
    _rDelay: 0,
    _ts: 1,
    _dp: 0,
    ratio: 0,
    _zTime: -nt,
    _prom: 0,
    _ps: !1,
    _rts: 1,
});
var se = (function (n) {
    Ia(t, n);
    function t(i, r) {
        var s;
        return (
            i === void 0 && (i = {}),
            (s = n.call(this, i) || this),
            (s.labels = {}),
            (s.smoothChildTiming = !!i.smoothChildTiming),
            (s.autoRemoveChildren = !!i.autoRemoveChildren),
            (s._sort = ce(i.sortChildren)),
            ft && Ge(i.parent || ft, ni(s), r),
            i.reversed && s.reverse(),
            i.paused && s.paused(!0),
            i.scrollTrigger && tl(ni(s), i.scrollTrigger),
            s
        );
    }
    var e = t.prototype;
    return (
        (e.to = function (r, s, o) {
            return (Gr(0, arguments, this), this);
        }),
        (e.from = function (r, s, o) {
            return (Gr(1, arguments, this), this);
        }),
        (e.fromTo = function (r, s, o, a) {
            return (Gr(2, arguments, this), this);
        }),
        (e.set = function (r, s, o) {
            return (
                (s.duration = 0),
                (s.parent = this),
                Ur(s).repeatDelay || (s.repeat = 0),
                (s.immediateRender = !!s.immediateRender),
                new Et(r, s, Ae(this, o), 1),
                this
            );
        }),
        (e.call = function (r, s, o) {
            return Ge(this, Et.delayedCall(0, r, s), o);
        }),
        (e.staggerTo = function (r, s, o, a, l, u, h) {
            return (
                (o.duration = s),
                (o.stagger = o.stagger || a),
                (o.onComplete = u),
                (o.onCompleteParams = h),
                (o.parent = this),
                new Et(r, o, Ae(this, l)),
                this
            );
        }),
        (e.staggerFrom = function (r, s, o, a, l, u, h) {
            return (
                (o.runBackwards = 1),
                (Ur(o).immediateRender = ce(o.immediateRender)),
                this.staggerTo(r, s, o, a, l, u, h)
            );
        }),
        (e.staggerFromTo = function (r, s, o, a, l, u, h, f) {
            return (
                (a.startAt = o),
                (Ur(a).immediateRender = ce(a.immediateRender)),
                this.staggerTo(r, s, a, l, u, h, f)
            );
        }),
        (e.render = function (r, s, o) {
            var a = this._time,
                l = this._dirty ? this.totalDuration() : this._tDur,
                u = this._dur,
                h = r <= 0 ? 0 : Ct(r),
                f = this._zTime < 0 != r < 0 && (this._initted || !u),
                d,
                c,
                _,
                p,
                m,
                w,
                b,
                E,
                v,
                y,
                T,
                x;
            if ((this !== ft && h > l && r >= 0 && (h = l), h !== this._tTime || o || f)) {
                if (
                    (a !== this._time && u && ((h += this._time - a), (r += this._time - a)),
                    (d = h),
                    (v = this._start),
                    (E = this._ts),
                    (w = !E),
                    f && (u || (a = this._zTime), (r || !s) && (this._zTime = r)),
                    this._repeat)
                ) {
                    if (((T = this._yoyo), (m = u + this._rDelay), this._repeat < -1 && r < 0))
                        return this.totalTime(m * 100 + r, s, o);
                    if (
                        ((d = Ct(h % m)),
                        h === l
                            ? ((p = this._repeat), (d = u))
                            : ((y = Ct(h / m)), (p = ~~y), p && p === y && ((d = u), p--), d > u && (d = u)),
                        (y = kr(this._tTime, m)),
                        !a && this._tTime && y !== p && this._tTime - y * m - this._dur <= 0 && (y = p),
                        T && p & 1 && ((d = u - d), (x = 1)),
                        p !== y && !this._lock)
                    ) {
                        var C = T && y & 1,
                            k = C === (T && p & 1);
                        if (
                            (p < y && (C = !C),
                            (a = C ? 0 : h % u ? u : h),
                            (this._lock = 1),
                            (this.render(a || (x ? 0 : Ct(p * m)), s, !u)._lock = 0),
                            (this._tTime = h),
                            !s && this.parent && Ee(this, 'onRepeat'),
                            this.vars.repeatRefresh && !x && (this.invalidate()._lock = 1),
                            (a && a !== this._time) ||
                                w !== !this._ts ||
                                (this.vars.onRepeat && !this.parent && !this._act))
                        )
                            return this;
                        if (
                            ((u = this._dur),
                            (l = this._tDur),
                            k &&
                                ((this._lock = 2),
                                (a = C ? u : -1e-4),
                                this.render(a, !0),
                                this.vars.repeatRefresh && !x && this.invalidate()),
                            (this._lock = 0),
                            !this._ts && !w)
                        )
                            return this;
                        _l(this, x);
                    }
                }
                if (
                    (this._hasPause &&
                        !this._forcing &&
                        this._lock < 2 &&
                        ((b = Nu(this, Ct(a), Ct(d))), b && (h -= d - (d = b._start))),
                    (this._tTime = h),
                    (this._time = d),
                    (this._act = !E),
                    this._initted ||
                        ((this._onUpdate = this.vars.onUpdate), (this._initted = 1), (this._zTime = r), (a = 0)),
                    !a && h && !s && !y && (Ee(this, 'onStart'), this._tTime !== h))
                )
                    return this;
                if (d >= a && r >= 0)
                    for (c = this._first; c; ) {
                        if (((_ = c._next), (c._act || d >= c._start) && c._ts && b !== c)) {
                            if (c.parent !== this) return this.render(r, s, o);
                            if (
                                (c.render(
                                    c._ts > 0
                                        ? (d - c._start) * c._ts
                                        : (c._dirty ? c.totalDuration() : c._tDur) + (d - c._start) * c._ts,
                                    s,
                                    o,
                                ),
                                d !== this._time || (!this._ts && !w))
                            ) {
                                ((b = 0), _ && (h += this._zTime = -nt));
                                break;
                            }
                        }
                        c = _;
                    }
                else {
                    c = this._last;
                    for (var P = r < 0 ? r : d; c; ) {
                        if (((_ = c._prev), (c._act || P <= c._end) && c._ts && b !== c)) {
                            if (c.parent !== this) return this.render(r, s, o);
                            if (
                                (c.render(
                                    c._ts > 0
                                        ? (P - c._start) * c._ts
                                        : (c._dirty ? c.totalDuration() : c._tDur) + (P - c._start) * c._ts,
                                    s,
                                    o || (Wt && mo(c)),
                                ),
                                d !== this._time || (!this._ts && !w))
                            ) {
                                ((b = 0), _ && (h += this._zTime = P ? -nt : nt));
                                break;
                            }
                        }
                        c = _;
                    }
                }
                if (b && !s && (this.pause(), (b.render(d >= a ? 0 : -nt)._zTime = d >= a ? 1 : -1), this._ts))
                    return ((this._start = v), hn(this), this.render(r, s, o));
                (this._onUpdate && !s && Ee(this, 'onUpdate', !0),
                    ((h === l && this._tTime >= this.totalDuration()) || (!h && a)) &&
                        (v === this._start || Math.abs(E) !== Math.abs(this._ts)) &&
                        (this._lock ||
                            ((r || !u) && ((h === l && this._ts > 0) || (!h && this._ts < 0)) && Ai(this, 1),
                            !s &&
                                !(r < 0 && !a) &&
                                (h || a || !l) &&
                                (Ee(this, h === l && r >= 0 ? 'onComplete' : 'onReverseComplete', !0),
                                this._prom && !(h < l && this.timeScale() > 0) && this._prom()))));
            }
            return this;
        }),
        (e.add = function (r, s) {
            var o = this;
            if ((ci(s) || (s = Ae(this, s, r)), !(r instanceof us))) {
                if (Kt(r))
                    return (
                        r.forEach(function (a) {
                            return o.add(a, s);
                        }),
                        this
                    );
                if (Ft(r)) return this.addLabel(r, s);
                if (gt(r)) r = Et.delayedCall(0, r);
                else return this;
            }
            return this !== r ? Ge(this, r, s) : this;
        }),
        (e.getChildren = function (r, s, o, a) {
            (r === void 0 && (r = !0), s === void 0 && (s = !0), o === void 0 && (o = !0), a === void 0 && (a = -Re));
            for (var l = [], u = this._first; u; )
                (u._start >= a &&
                    (u instanceof Et
                        ? s && l.push(u)
                        : (o && l.push(u), r && l.push.apply(l, u.getChildren(!0, s, o)))),
                    (u = u._next));
            return l;
        }),
        (e.getById = function (r) {
            for (var s = this.getChildren(1, 1, 1), o = s.length; o--; ) if (s[o].vars.id === r) return s[o];
        }),
        (e.remove = function (r) {
            return Ft(r)
                ? this.removeLabel(r)
                : gt(r)
                  ? this.killTweensOf(r)
                  : (r.parent === this && un(this, r), r === this._recent && (this._recent = this._last), Gi(this));
        }),
        (e.totalTime = function (r, s) {
            return arguments.length
                ? ((this._forcing = 1),
                  !this._dp &&
                      this._ts &&
                      (this._start = Ct(
                          xe.time - (this._ts > 0 ? r / this._ts : (this.totalDuration() - r) / -this._ts),
                      )),
                  n.prototype.totalTime.call(this, r, s),
                  (this._forcing = 0),
                  this)
                : this._tTime;
        }),
        (e.addLabel = function (r, s) {
            return ((this.labels[r] = Ae(this, s)), this);
        }),
        (e.removeLabel = function (r) {
            return (delete this.labels[r], this);
        }),
        (e.addPause = function (r, s, o) {
            var a = Et.delayedCall(0, s || os, o);
            return ((a.data = 'isPause'), (this._hasPause = 1), Ge(this, a, Ae(this, r)));
        }),
        (e.removePause = function (r) {
            var s = this._first;
            for (r = Ae(this, r); s; ) (s._start === r && s.data === 'isPause' && Ai(s), (s = s._next));
        }),
        (e.killTweensOf = function (r, s, o) {
            for (var a = this.getTweensOf(r, o), l = a.length; l--; ) Si !== a[l] && a[l].kill(r, s);
            return this;
        }),
        (e.getTweensOf = function (r, s) {
            for (var o = [], a = Le(r), l = this._first, u = ci(s), h; l; )
                (l instanceof Et
                    ? Au(l._targets, a) &&
                      (u
                          ? (!Si || (l._initted && l._ts)) &&
                            l.globalTime(0) <= s &&
                            l.globalTime(l.totalDuration()) > s
                          : !s || l.isActive()) &&
                      o.push(l)
                    : (h = l.getTweensOf(a, s)).length && o.push.apply(o, h),
                    (l = l._next));
            return o;
        }),
        (e.tweenTo = function (r, s) {
            s = s || {};
            var o = this,
                a = Ae(o, r),
                l = s,
                u = l.startAt,
                h = l.onStart,
                f = l.onStartParams,
                d = l.immediateRender,
                c,
                _ = Et.to(
                    o,
                    Pe(
                        {
                            ease: s.ease || 'none',
                            lazy: !1,
                            immediateRender: !1,
                            time: a,
                            overwrite: 'auto',
                            duration:
                                s.duration ||
                                Math.abs((a - (u && 'time' in u ? u.time : o._time)) / o.timeScale()) ||
                                nt,
                            onStart: function () {
                                if ((o.pause(), !c)) {
                                    var m =
                                        s.duration ||
                                        Math.abs((a - (u && 'time' in u ? u.time : o._time)) / o.timeScale());
                                    (_._dur !== m && Pr(_, m, 0, 1).render(_._time, !0, !0), (c = 1));
                                }
                                h && h.apply(_, f || []);
                            },
                        },
                        s,
                    ),
                );
            return d ? _.render(0) : _;
        }),
        (e.tweenFromTo = function (r, s, o) {
            return this.tweenTo(s, Pe({startAt: {time: Ae(this, r)}}, o));
        }),
        (e.recent = function () {
            return this._recent;
        }),
        (e.nextLabel = function (r) {
            return (r === void 0 && (r = this._time), Vo(this, Ae(this, r)));
        }),
        (e.previousLabel = function (r) {
            return (r === void 0 && (r = this._time), Vo(this, Ae(this, r), 1));
        }),
        (e.currentLabel = function (r) {
            return arguments.length ? this.seek(r, !0) : this.previousLabel(this._time + nt);
        }),
        (e.shiftChildren = function (r, s, o) {
            o === void 0 && (o = 0);
            for (var a = this._first, l = this.labels, u; a; )
                (a._start >= o && ((a._start += r), (a._end += r)), (a = a._next));
            if (s) for (u in l) l[u] >= o && (l[u] += r);
            return Gi(this);
        }),
        (e.invalidate = function (r) {
            var s = this._first;
            for (this._lock = 0; s; ) (s.invalidate(r), (s = s._next));
            return n.prototype.invalidate.call(this, r);
        }),
        (e.clear = function (r) {
            r === void 0 && (r = !0);
            for (var s = this._first, o; s; ) ((o = s._next), this.remove(s), (s = o));
            return (this._dp && (this._time = this._tTime = this._pTime = 0), r && (this.labels = {}), Gi(this));
        }),
        (e.totalDuration = function (r) {
            var s = 0,
                o = this,
                a = o._last,
                l = Re,
                u,
                h,
                f;
            if (arguments.length)
                return o.timeScale((o._repeat < 0 ? o.duration() : o.totalDuration()) / (o.reversed() ? -r : r));
            if (o._dirty) {
                for (f = o.parent; a; )
                    ((u = a._prev),
                        a._dirty && a.totalDuration(),
                        (h = a._start),
                        h > l && o._sort && a._ts && !o._lock
                            ? ((o._lock = 1), (Ge(o, a, h - a._delay, 1)._lock = 0))
                            : (l = h),
                        h < 0 &&
                            a._ts &&
                            ((s -= h),
                            ((!f && !o._dp) || (f && f.smoothChildTiming)) &&
                                ((o._start += h / o._ts), (o._time -= h), (o._tTime -= h)),
                            o.shiftChildren(-h, !1, -1 / 0),
                            (l = 0)),
                        a._end > s && a._ts && (s = a._end),
                        (a = u));
                (Pr(o, o === ft && o._time > s ? o._time : s, 1, 1), (o._dirty = 0));
            }
            return o._tDur;
        }),
        (t.updateRoot = function (r) {
            if ((ft._ts && (ja(ft, Qs(r, ft)), (Ua = xe.frame)), xe.frame >= Wo)) {
                Wo += Ce.autoSleep || 120;
                var s = ft._first;
                if ((!s || !s._ts) && Ce.autoSleep && xe._listeners.length < 2) {
                    for (; s && !s._ts; ) s = s._next;
                    s || xe.sleep();
                }
            }
        }),
        t
    );
})(us);
Pe(se.prototype, {_lock: 0, _hasPause: 0, _forcing: 0});
var Ju = function (t, e, i, r, s, o, a) {
        var l = new de(this._pt, t, e, 0, 1, xl, null, s),
            u = 0,
            h = 0,
            f,
            d,
            c,
            _,
            p,
            m,
            w,
            b;
        for (
            l.b = i,
                l.e = r,
                i += '',
                r += '',
                (w = ~r.indexOf('random(')) && (r = as(r)),
                o && ((b = [i, r]), o(b, t, e), (i = b[0]), (r = b[1])),
                d = i.match(pn) || [];
            (f = pn.exec(r));

        )
            ((_ = f[0]),
                (p = r.substring(u, f.index)),
                c ? (c = (c + 1) % 5) : p.substr(-5) === 'rgba(' && (c = 1),
                _ !== d[h++] &&
                    ((m = parseFloat(d[h - 1]) || 0),
                    (l._pt = {
                        _next: l._pt,
                        p: p || h === 1 ? p : ',',
                        s: m,
                        c: _.charAt(1) === '=' ? vr(m, _) - m : parseFloat(_) - m,
                        m: c && c < 4 ? Math.round : 0,
                    }),
                    (u = pn.lastIndex)));
        return (
            (l.c = u < r.length ? r.substring(u, r.length) : ''),
            (l.fp = a),
            (qa.test(r) || w) && (l.e = 0),
            (this._pt = l),
            l
        );
    },
    yo = function (t, e, i, r, s, o, a, l, u, h) {
        gt(r) && (r = r(s || 0, t, o));
        var f = t[e],
            d =
                i !== 'get'
                    ? i
                    : gt(f)
                      ? u
                          ? t[e.indexOf('set') || !gt(t['get' + e.substr(3)]) ? e : 'get' + e.substr(3)](u)
                          : t[e]()
                      : f,
            c = gt(f) ? (u ? sh : Sl) : wo,
            _;
        if (
            (Ft(r) &&
                (~r.indexOf('random(') && (r = as(r)),
                r.charAt(1) === '=' && ((_ = vr(d, r) + (Gt(d) || 0)), (_ || _ === 0) && (r = _))),
            !h || d !== r || Wn)
        )
            return !isNaN(d * r) && r !== ''
                ? ((_ = new de(this._pt, t, e, +d || 0, r - (d || 0), typeof f == 'boolean' ? oh : bl, 0, c)),
                  u && (_.fp = u),
                  a && _.modifier(a, this, t),
                  (this._pt = _))
                : (!f && !(e in t) && fo(e, r), Ju.call(this, t, e, d, r, c, l || Ce.stringFilter, u));
    },
    th = function (t, e, i, r, s) {
        if ((gt(t) && (t = jr(t, s, e, i, r)), !Je(t) || (t.style && t.nodeType) || Kt(t) || Wa(t)))
            return Ft(t) ? jr(t, s, e, i, r) : t;
        var o = {},
            a;
        for (a in t) o[a] = jr(t[a], s, e, i, r);
        return o;
    },
    yl = function (t, e, i, r, s, o) {
        var a, l, u, h;
        if (
            Se[t] &&
            (a = new Se[t]()).init(s, a.rawVars ? e[t] : th(e[t], r, s, o, i), i, r, o) !== !1 &&
            ((i._pt = l = new de(i._pt, s, t, 0, 1, a.render, a, 0, a.priority)), i !== mr)
        )
            for (u = i._ptLookup[i._targets.indexOf(s)], h = a._props.length; h--; ) u[a._props[h]] = l;
        return a;
    },
    Si,
    Wn,
    vo = function n(t, e, i) {
        var r = t.vars,
            s = r.ease,
            o = r.startAt,
            a = r.immediateRender,
            l = r.lazy,
            u = r.onUpdate,
            h = r.runBackwards,
            f = r.yoyoEase,
            d = r.keyframes,
            c = r.autoRevert,
            _ = t._dur,
            p = t._startAt,
            m = t._targets,
            w = t.parent,
            b = w && w.data === 'nested' ? w.vars.targets : m,
            E = t._overwrite === 'auto' && !lo,
            v = t.timeline,
            y,
            T,
            x,
            C,
            k,
            P,
            z,
            O,
            D,
            I,
            W,
            B,
            R;
        if (
            (v && (!d || !s) && (s = 'none'),
            (t._ease = ji(s, Er.ease)),
            (t._yEase = f ? pl(ji(f === !0 ? s : f, Er.ease)) : 0),
            f && t._yoyo && !t._repeat && ((f = t._yEase), (t._yEase = t._ease), (t._ease = f)),
            (t._from = !v && !!r.runBackwards),
            !v || (d && !r.stagger))
        ) {
            if (
                ((O = m[0] ? Ui(m[0]).harness : 0),
                (B = O && r[O.prop]),
                (y = Ks(r, po)),
                p &&
                    (p._zTime < 0 && p.progress(1),
                    e < 0 && h && a && !c ? p.render(-1, !0) : p.revert(h && _ ? Fs : Pu),
                    (p._lazy = 0)),
                o)
            ) {
                if (
                    (Ai(
                        (t._startAt = Et.set(
                            m,
                            Pe(
                                {
                                    data: 'isStart',
                                    overwrite: !1,
                                    parent: w,
                                    immediateRender: !0,
                                    lazy: !p && ce(l),
                                    startAt: null,
                                    delay: 0,
                                    onUpdate:
                                        u &&
                                        function () {
                                            return Ee(t, 'onUpdate');
                                        },
                                    stagger: 0,
                                },
                                o,
                            ),
                        )),
                    ),
                    (t._startAt._dp = 0),
                    (t._startAt._sat = t),
                    e < 0 && (Wt || (!a && !c)) && t._startAt.revert(Fs),
                    a && _ && e <= 0 && i <= 0)
                ) {
                    e && (t._zTime = e);
                    return;
                }
            } else if (h && _ && !p) {
                if (
                    (e && (a = !1),
                    (x = Pe(
                        {
                            overwrite: !1,
                            data: 'isFromStart',
                            lazy: a && !p && ce(l),
                            immediateRender: a,
                            stagger: 0,
                            parent: w,
                        },
                        y,
                    )),
                    B && (x[O.prop] = B),
                    Ai((t._startAt = Et.set(m, x))),
                    (t._startAt._dp = 0),
                    (t._startAt._sat = t),
                    e < 0 && (Wt ? t._startAt.revert(Fs) : t._startAt.render(-1, !0)),
                    (t._zTime = e),
                    !a)
                )
                    n(t._startAt, nt, nt);
                else if (!e) return;
            }
            for (t._pt = t._ptCache = 0, l = (_ && ce(l)) || (l && !_), T = 0; T < m.length; T++) {
                if (
                    ((k = m[T]),
                    (z = k._gsap || go(m)[T]._gsap),
                    (t._ptLookup[T] = I = {}),
                    Ln[z.id] && ki.length && js(),
                    (W = b === m ? T : b.indexOf(k)),
                    O &&
                        (D = new O()).init(k, B || y, t, W, b) !== !1 &&
                        ((t._pt = C = new de(t._pt, k, D.name, 0, 1, D.render, D, 0, D.priority)),
                        D._props.forEach(function (H) {
                            I[H] = C;
                        }),
                        D.priority && (P = 1)),
                    !O || B)
                )
                    for (x in y)
                        Se[x] && (D = yl(x, y, t, W, k, b))
                            ? D.priority && (P = 1)
                            : (I[x] = C = yo.call(t, k, x, 'get', y[x], W, b, 0, r.stringFilter));
                (t._op && t._op[T] && t.kill(k, t._op[T]),
                    E && t._pt && ((Si = t), ft.killTweensOf(k, I, t.globalTime(e)), (R = !t.parent), (Si = 0)),
                    t._pt && l && (Ln[z.id] = 1));
            }
            (P && Tl(t), t._onInit && t._onInit(t));
        }
        ((t._onUpdate = u), (t._initted = (!t._op || t._pt) && !R), d && e <= 0 && v.render(Re, !0, !0));
    },
    eh = function (t, e, i, r, s, o, a, l) {
        var u = ((t._pt && t._ptCache) || (t._ptCache = {}))[e],
            h,
            f,
            d,
            c;
        if (!u)
            for (u = t._ptCache[e] = [], d = t._ptLookup, c = t._targets.length; c--; ) {
                if (((h = d[c][e]), h && h.d && h.d._pt)) for (h = h.d._pt; h && h.p !== e && h.fp !== e; ) h = h._next;
                if (!h)
                    return (
                        (Wn = 1),
                        (t.vars[e] = '+=0'),
                        vo(t, a),
                        (Wn = 0),
                        l ? ns(e + ' not eligible for reset') : 1
                    );
                u.push(h);
            }
        for (c = u.length; c--; )
            ((f = u[c]),
                (h = f._pt || f),
                (h.s = (r || r === 0) && !s ? r : h.s + (r || 0) + o * h.c),
                (h.c = i - h.s),
                f.e && (f.e = wt(i) + Gt(f.e)),
                f.b && (f.b = h.s + Gt(f.b)));
    },
    ih = function (t, e) {
        var i = t[0] ? Ui(t[0]).harness : 0,
            r = i && i.aliases,
            s,
            o,
            a,
            l;
        if (!r) return e;
        s = Cr({}, e);
        for (o in r) if (o in s) for (l = r[o].split(','), a = l.length; a--; ) s[l[a]] = s[o];
        return s;
    },
    rh = function (t, e, i, r) {
        var s = e.ease || r || 'power1.inOut',
            o,
            a;
        if (Kt(e))
            ((a = i[t] || (i[t] = [])),
                e.forEach(function (l, u) {
                    return a.push({t: (u / (e.length - 1)) * 100, v: l, e: s});
                }));
        else for (o in e) ((a = i[o] || (i[o] = [])), o === 'ease' || a.push({t: parseFloat(t), v: e[o], e: s}));
    },
    jr = function (t, e, i, r, s) {
        return gt(t) ? t.call(e, i, r, s) : Ft(t) && ~t.indexOf('random(') ? as(t) : t;
    },
    vl = _o + 'repeat,repeatDelay,yoyo,repeatRefresh,yoyoEase,autoRevert',
    wl = {};
fe(vl + ',id,stagger,delay,duration,paused,scrollTrigger', function (n) {
    return (wl[n] = 1);
});
var Et = (function (n) {
    Ia(t, n);
    function t(i, r, s, o) {
        var a;
        (typeof r == 'number' && ((s.duration = r), (r = s), (s = null)), (a = n.call(this, o ? r : Ur(r)) || this));
        var l = a.vars,
            u = l.duration,
            h = l.delay,
            f = l.immediateRender,
            d = l.stagger,
            c = l.overwrite,
            _ = l.keyframes,
            p = l.defaults,
            m = l.scrollTrigger,
            w = l.yoyoEase,
            b = r.parent || ft,
            E = (Kt(i) || Wa(i) ? ci(i[0]) : 'length' in r) ? [i] : Le(i),
            v,
            y,
            T,
            x,
            C,
            k,
            P,
            z;
        if (
            ((a._targets = E.length
                ? go(E)
                : ns('GSAP target ' + i + ' not found. https://gsap.com', !Ce.nullTargetWarn) || []),
            (a._ptLookup = []),
            (a._overwrite = c),
            _ || d || ws(u) || ws(h))
        ) {
            if (
                ((r = a.vars),
                (v = a.timeline =
                    new se({
                        data: 'nested',
                        defaults: p || {},
                        targets: b && b.data === 'nested' ? b.vars.targets : E,
                    })),
                v.kill(),
                (v.parent = v._dp = ni(a)),
                (v._start = 0),
                d || ws(u) || ws(h))
            ) {
                if (((x = E.length), (P = d && sl(d)), Je(d)))
                    for (C in d) ~vl.indexOf(C) && (z || (z = {}), (z[C] = d[C]));
                for (y = 0; y < x; y++)
                    ((T = Ks(r, wl)),
                        (T.stagger = 0),
                        w && (T.yoyoEase = w),
                        z && Cr(T, z),
                        (k = E[y]),
                        (T.duration = +jr(u, ni(a), y, k, E)),
                        (T.delay = (+jr(h, ni(a), y, k, E) || 0) - a._delay),
                        !d && x === 1 && T.delay && ((a._delay = h = T.delay), (a._start += h), (T.delay = 0)),
                        v.to(k, T, P ? P(y, k, E) : 0),
                        (v._ease = Z.none));
                v.duration() ? (u = h = 0) : (a.timeline = 0);
            } else if (_) {
                (Ur(Pe(v.vars.defaults, {ease: 'none'})), (v._ease = ji(_.ease || r.ease || 'none')));
                var O = 0,
                    D,
                    I,
                    W;
                if (Kt(_))
                    (_.forEach(function (B) {
                        return v.to(E, B, '>');
                    }),
                        v.duration());
                else {
                    T = {};
                    for (C in _) C === 'ease' || C === 'easeEach' || rh(C, _[C], T, _.easeEach);
                    for (C in T)
                        for (
                            D = T[C].sort(function (B, R) {
                                return B.t - R.t;
                            }),
                                O = 0,
                                y = 0;
                            y < D.length;
                            y++
                        )
                            ((I = D[y]),
                                (W = {ease: I.e, duration: ((I.t - (y ? D[y - 1].t : 0)) / 100) * u}),
                                (W[C] = I.v),
                                v.to(E, W, O),
                                (O += W.duration));
                    v.duration() < u && v.to({}, {duration: u - v.duration()});
                }
            }
            u || a.duration((u = v.duration()));
        } else a.timeline = 0;
        return (
            c === !0 && !lo && ((Si = ni(a)), ft.killTweensOf(E), (Si = 0)),
            Ge(b, ni(a), s),
            r.reversed && a.reverse(),
            r.paused && a.paused(!0),
            (f || (!u && !_ && a._start === Ct(b._time) && ce(f) && Lu(ni(a)) && b.data !== 'nested')) &&
                ((a._tTime = -nt), a.render(Math.max(0, -h) || 0)),
            m && tl(ni(a), m),
            a
        );
    }
    var e = t.prototype;
    return (
        (e.render = function (r, s, o) {
            var a = this._time,
                l = this._tDur,
                u = this._dur,
                h = r < 0,
                f = r > l - nt && !h ? l : r < nt ? 0 : r,
                d,
                c,
                _,
                p,
                m,
                w,
                b,
                E,
                v;
            if (!u) zu(this, r, s, o);
            else if (
                f !== this._tTime ||
                !r ||
                o ||
                (!this._initted && this._tTime) ||
                (this._startAt && this._zTime < 0 !== h) ||
                this._lazy
            ) {
                if (((d = f), (E = this.timeline), this._repeat)) {
                    if (((p = u + this._rDelay), this._repeat < -1 && h)) return this.totalTime(p * 100 + r, s, o);
                    if (
                        ((d = Ct(f % p)),
                        f === l
                            ? ((_ = this._repeat), (d = u))
                            : ((m = Ct(f / p)), (_ = ~~m), _ && _ === m ? ((d = u), _--) : d > u && (d = u)),
                        (w = this._yoyo && _ & 1),
                        w && ((v = this._yEase), (d = u - d)),
                        (m = kr(this._tTime, p)),
                        d === a && !o && this._initted && _ === m)
                    )
                        return ((this._tTime = f), this);
                    _ !== m &&
                        (E && this._yEase && _l(E, w),
                        this.vars.repeatRefresh &&
                            !w &&
                            !this._lock &&
                            d !== p &&
                            this._initted &&
                            ((this._lock = o = 1), (this.render(Ct(p * _), !0).invalidate()._lock = 0)));
                }
                if (!this._initted) {
                    if (el(this, h ? r : d, o, s, f)) return ((this._tTime = 0), this);
                    if (a !== this._time && !(o && this.vars.repeatRefresh && _ !== m)) return this;
                    if (u !== this._dur) return this.render(r, s, o);
                }
                if (
                    ((this._tTime = f),
                    (this._time = d),
                    !this._act && this._ts && ((this._act = 1), (this._lazy = 0)),
                    (this.ratio = b = (v || this._ease)(d / u)),
                    this._from && (this.ratio = b = 1 - b),
                    !a && f && !s && !m && (Ee(this, 'onStart'), this._tTime !== f))
                )
                    return this;
                for (c = this._pt; c; ) (c.r(b, c.d), (c = c._next));
                ((E && E.render(r < 0 ? r : E._dur * E._ease(d / this._dur), s, o)) ||
                    (this._startAt && (this._zTime = r)),
                    this._onUpdate && !s && (h && Fn(this, r, s, o), Ee(this, 'onUpdate')),
                    this._repeat && _ !== m && this.vars.onRepeat && !s && this.parent && Ee(this, 'onRepeat'),
                    (f === this._tDur || !f) &&
                        this._tTime === f &&
                        (h && !this._onUpdate && Fn(this, r, !0, !0),
                        (r || !u) && ((f === this._tDur && this._ts > 0) || (!f && this._ts < 0)) && Ai(this, 1),
                        !s &&
                            !(h && !a) &&
                            (f || a || w) &&
                            (Ee(this, f === l ? 'onComplete' : 'onReverseComplete', !0),
                            this._prom && !(f < l && this.timeScale() > 0) && this._prom())));
            }
            return this;
        }),
        (e.targets = function () {
            return this._targets;
        }),
        (e.invalidate = function (r) {
            return (
                (!r || !this.vars.runBackwards) && (this._startAt = 0),
                (this._pt = this._op = this._onUpdate = this._lazy = this.ratio = 0),
                (this._ptLookup = []),
                this.timeline && this.timeline.invalidate(r),
                n.prototype.invalidate.call(this, r)
            );
        }),
        (e.resetTo = function (r, s, o, a, l) {
            (ls || xe.wake(), this._ts || this.play());
            var u = Math.min(this._dur, (this._dp._time - this._start) * this._ts),
                h;
            return (
                this._initted || vo(this, u),
                (h = this._ease(u / this._dur)),
                eh(this, r, s, o, a, h, u, l)
                    ? this.resetTo(r, s, o, a, 1)
                    : (cn(this, 0),
                      this.parent || Za(this._dp, this, '_first', '_last', this._dp._sort ? '_start' : 0),
                      this.render(0))
            );
        }),
        (e.kill = function (r, s) {
            if ((s === void 0 && (s = 'all'), !r && (!s || s === 'all')))
                return (
                    (this._lazy = this._pt = 0),
                    this.parent ? Wr(this) : this.scrollTrigger && this.scrollTrigger.kill(!!Wt),
                    this
                );
            if (this.timeline) {
                var o = this.timeline.totalDuration();
                return (
                    this.timeline.killTweensOf(r, s, Si && Si.vars.overwrite !== !0)._first || Wr(this),
                    this.parent &&
                        o !== this.timeline.totalDuration() &&
                        Pr(this, (this._dur * this.timeline._tDur) / o, 0, 1),
                    this
                );
            }
            var a = this._targets,
                l = r ? Le(r) : a,
                u = this._ptLookup,
                h = this._pt,
                f,
                d,
                c,
                _,
                p,
                m,
                w;
            if ((!s || s === 'all') && Du(a, l)) return (s === 'all' && (this._pt = 0), Wr(this));
            for (
                f = this._op = this._op || [],
                    s !== 'all' &&
                        (Ft(s) &&
                            ((p = {}),
                            fe(s, function (b) {
                                return (p[b] = 1);
                            }),
                            (s = p)),
                        (s = ih(a, s))),
                    w = a.length;
                w--;

            )
                if (~l.indexOf(a[w])) {
                    ((d = u[w]), s === 'all' ? ((f[w] = s), (_ = d), (c = {})) : ((c = f[w] = f[w] || {}), (_ = s)));
                    for (p in _)
                        ((m = d && d[p]),
                            m && ((!('kill' in m.d) || m.d.kill(p) === !0) && un(this, m, '_pt'), delete d[p]),
                            c !== 'all' && (c[p] = 1));
                }
            return (this._initted && !this._pt && h && Wr(this), this);
        }),
        (t.to = function (r, s) {
            return new t(r, s, arguments[2]);
        }),
        (t.from = function (r, s) {
            return Gr(1, arguments);
        }),
        (t.delayedCall = function (r, s, o, a) {
            return new t(s, 0, {
                immediateRender: !1,
                lazy: !1,
                overwrite: !1,
                delay: r,
                onComplete: s,
                onReverseComplete: s,
                onCompleteParams: o,
                onReverseCompleteParams: o,
                callbackScope: a,
            });
        }),
        (t.fromTo = function (r, s, o) {
            return Gr(2, arguments);
        }),
        (t.set = function (r, s) {
            return ((s.duration = 0), s.repeatDelay || (s.repeat = 0), new t(r, s));
        }),
        (t.killTweensOf = function (r, s, o) {
            return ft.killTweensOf(r, s, o);
        }),
        t
    );
})(us);
Pe(Et.prototype, {_targets: [], _lazy: 0, _startAt: 0, _op: 0, _onInit: 0});
fe('staggerTo,staggerFrom,staggerFromTo', function (n) {
    Et[n] = function () {
        var t = new se(),
            e = Nn.call(arguments, 0);
        return (e.splice(n === 'staggerFromTo' ? 5 : 4, 0, 0), t[n].apply(t, e));
    };
});
var wo = function (t, e, i) {
        return (t[e] = i);
    },
    Sl = function (t, e, i) {
        return t[e](i);
    },
    sh = function (t, e, i, r) {
        return t[e](r.fp, i);
    },
    nh = function (t, e, i) {
        return t.setAttribute(e, i);
    },
    So = function (t, e) {
        return gt(t[e]) ? Sl : uo(t[e]) && t.setAttribute ? nh : wo;
    },
    bl = function (t, e) {
        return e.set(e.t, e.p, Math.round((e.s + e.c * t) * 1e6) / 1e6, e);
    },
    oh = function (t, e) {
        return e.set(e.t, e.p, !!(e.s + e.c * t), e);
    },
    xl = function (t, e) {
        var i = e._pt,
            r = '';
        if (!t && e.b) r = e.b;
        else if (t === 1 && e.e) r = e.e;
        else {
            for (; i; )
                ((r = i.p + (i.m ? i.m(i.s + i.c * t) : Math.round((i.s + i.c * t) * 1e4) / 1e4) + r), (i = i._next));
            r += e.c;
        }
        e.set(e.t, e.p, r, e);
    },
    bo = function (t, e) {
        for (var i = e._pt; i; ) (i.r(t, i.d), (i = i._next));
    },
    ah = function (t, e, i, r) {
        for (var s = this._pt, o; s; ) ((o = s._next), s.p === r && s.modifier(t, e, i), (s = o));
    },
    lh = function (t) {
        for (var e = this._pt, i, r; e; )
            ((r = e._next), (e.p === t && !e.op) || e.op === t ? un(this, e, '_pt') : e.dep || (i = 1), (e = r));
        return !i;
    },
    uh = function (t, e, i, r) {
        r.mSet(t, e, r.m.call(r.tween, i, r.mt), r);
    },
    Tl = function (t) {
        for (var e = t._pt, i, r, s, o; e; ) {
            for (i = e._next, r = s; r && r.pr > e.pr; ) r = r._next;
            ((e._prev = r ? r._prev : o) ? (e._prev._next = e) : (s = e),
                (e._next = r) ? (r._prev = e) : (o = e),
                (e = i));
        }
        t._pt = s;
    },
    de = (function () {
        function n(e, i, r, s, o, a, l, u, h) {
            ((this.t = i),
                (this.s = s),
                (this.c = o),
                (this.p = r),
                (this.r = a || bl),
                (this.d = l || this),
                (this.set = u || wo),
                (this.pr = h || 0),
                (this._next = e),
                e && (e._prev = this));
        }
        var t = n.prototype;
        return (
            (t.modifier = function (i, r, s) {
                ((this.mSet = this.mSet || this.set), (this.set = uh), (this.m = i), (this.mt = s), (this.tween = r));
            }),
            n
        );
    })();
fe(
    _o +
        'parent,duration,ease,delay,overwrite,runBackwards,startAt,yoyo,immediateRender,repeat,repeatDelay,data,paused,reversed,lazy,callbackScope,stringFilter,id,yoyoEase,stagger,inherit,repeatRefresh,keyframes,autoRevert,scrollTrigger',
    function (n) {
        return (po[n] = 1);
    },
);
ke.TweenMax = ke.TweenLite = Et;
ke.TimelineLite = ke.TimelineMax = se;
ft = new se({sortChildren: !1, defaults: Er, autoRemoveChildren: !0, id: 'root', smoothChildTiming: !0});
Ce.stringFilter = dl;
var Ki = [],
    Ns = {},
    hh = [],
    $o = 0,
    ch = 0,
    vn = function (t) {
        return (Ns[t] || hh).map(function (e) {
            return e();
        });
    },
    Yn = function () {
        var t = Date.now(),
            e = [];
        t - $o > 2 &&
            (vn('matchMediaInit'),
            Ki.forEach(function (i) {
                var r = i.queries,
                    s = i.conditions,
                    o,
                    a,
                    l,
                    u;
                for (a in r) ((o = $e.matchMedia(r[a]).matches), o && (l = 1), o !== s[a] && ((s[a] = o), (u = 1)));
                u && (i.revert(), l && e.push(i));
            }),
            vn('matchMediaRevert'),
            e.forEach(function (i) {
                return i.onMatch(i, function (r) {
                    return i.add(null, r);
                });
            }),
            ($o = t),
            vn('matchMedia'));
    },
    El = (function () {
        function n(e, i) {
            ((this.selector = i && In(i)),
                (this.data = []),
                (this._r = []),
                (this.isReverted = !1),
                (this.id = ch++),
                e && this.add(e));
        }
        var t = n.prototype;
        return (
            (t.add = function (i, r, s) {
                gt(i) && ((s = r), (r = i), (i = gt));
                var o = this,
                    a = function () {
                        var u = ht,
                            h = o.selector,
                            f;
                        return (
                            u && u !== o && u.data.push(o),
                            s && (o.selector = In(s)),
                            (ht = o),
                            (f = r.apply(o, arguments)),
                            gt(f) && o._r.push(f),
                            (ht = u),
                            (o.selector = h),
                            (o.isReverted = !1),
                            f
                        );
                    };
                return (
                    (o.last = a),
                    i === gt
                        ? a(o, function (l) {
                              return o.add(null, l);
                          })
                        : i
                          ? (o[i] = a)
                          : a
                );
            }),
            (t.ignore = function (i) {
                var r = ht;
                ((ht = null), i(this), (ht = r));
            }),
            (t.getTweens = function () {
                var i = [];
                return (
                    this.data.forEach(function (r) {
                        return r instanceof n
                            ? i.push.apply(i, r.getTweens())
                            : r instanceof Et && !(r.parent && r.parent.data === 'nested') && i.push(r);
                    }),
                    i
                );
            }),
            (t.clear = function () {
                this._r.length = this.data.length = 0;
            }),
            (t.kill = function (i, r) {
                var s = this;
                if (
                    (i
                        ? (function () {
                              for (var a = s.getTweens(), l = s.data.length, u; l--; )
                                  ((u = s.data[l]),
                                      u.data === 'isFlip' &&
                                          (u.revert(),
                                          u.getChildren(!0, !0, !1).forEach(function (h) {
                                              return a.splice(a.indexOf(h), 1);
                                          })));
                              for (
                                  a
                                      .map(function (h) {
                                          return {
                                              g:
                                                  h._dur || h._delay || (h._sat && !h._sat.vars.immediateRender)
                                                      ? h.globalTime(0)
                                                      : -1 / 0,
                                              t: h,
                                          };
                                      })
                                      .sort(function (h, f) {
                                          return f.g - h.g || -1 / 0;
                                      })
                                      .forEach(function (h) {
                                          return h.t.revert(i);
                                      }),
                                      l = s.data.length;
                                  l--;

                              )
                                  ((u = s.data[l]),
                                      u instanceof se
                                          ? u.data !== 'nested' &&
                                            (u.scrollTrigger && u.scrollTrigger.revert(), u.kill())
                                          : !(u instanceof Et) && u.revert && u.revert(i));
                              (s._r.forEach(function (h) {
                                  return h(i, s);
                              }),
                                  (s.isReverted = !0));
                          })()
                        : this.data.forEach(function (a) {
                              return a.kill && a.kill();
                          }),
                    this.clear(),
                    r)
                )
                    for (var o = Ki.length; o--; ) Ki[o].id === this.id && Ki.splice(o, 1);
            }),
            (t.revert = function (i) {
                this.kill(i || {});
            }),
            n
        );
    })(),
    fh = (function () {
        function n(e) {
            ((this.contexts = []), (this.scope = e), ht && ht.data.push(this));
        }
        var t = n.prototype;
        return (
            (t.add = function (i, r, s) {
                Je(i) || (i = {matches: i});
                var o = new El(0, s || this.scope),
                    a = (o.conditions = {}),
                    l,
                    u,
                    h;
                (ht && !o.selector && (o.selector = ht.selector),
                    this.contexts.push(o),
                    (r = o.add('onMatch', r)),
                    (o.queries = i));
                for (u in i)
                    u === 'all'
                        ? (h = 1)
                        : ((l = $e.matchMedia(i[u])),
                          l &&
                              (Ki.indexOf(o) < 0 && Ki.push(o),
                              (a[u] = l.matches) && (h = 1),
                              l.addListener ? l.addListener(Yn) : l.addEventListener('change', Yn)));
                return (
                    h &&
                        r(o, function (f) {
                            return o.add(null, f);
                        }),
                    this
                );
            }),
            (t.revert = function (i) {
                this.kill(i || {});
            }),
            (t.kill = function (i) {
                this.contexts.forEach(function (r) {
                    return r.kill(i, !0);
                });
            }),
            n
        );
    })(),
    Zs = {
        registerPlugin: function () {
            for (var t = arguments.length, e = new Array(t), i = 0; i < t; i++) e[i] = arguments[i];
            e.forEach(function (r) {
                return hl(r);
            });
        },
        timeline: function (t) {
            return new se(t);
        },
        getTweensOf: function (t, e) {
            return ft.getTweensOf(t, e);
        },
        getProperty: function (t, e, i, r) {
            Ft(t) && (t = Le(t)[0]);
            var s = Ui(t || {}).get,
                o = i ? Qa : Ka;
            return (
                i === 'native' && (i = ''),
                t &&
                    (e
                        ? o(((Se[e] && Se[e].get) || s)(t, e, i, r))
                        : function (a, l, u) {
                              return o(((Se[a] && Se[a].get) || s)(t, a, l, u));
                          })
            );
        },
        quickSetter: function (t, e, i) {
            if (((t = Le(t)), t.length > 1)) {
                var r = t.map(function (h) {
                        return _e.quickSetter(h, e, i);
                    }),
                    s = r.length;
                return function (h) {
                    for (var f = s; f--; ) r[f](h);
                };
            }
            t = t[0] || {};
            var o = Se[e],
                a = Ui(t),
                l = (a.harness && (a.harness.aliases || {})[e]) || e,
                u = o
                    ? function (h) {
                          var f = new o();
                          ((mr._pt = 0), f.init(t, i ? h + i : h, mr, 0, [t]), f.render(1, f), mr._pt && bo(1, mr));
                      }
                    : a.set(t, l);
            return o
                ? u
                : function (h) {
                      return u(t, l, i ? h + i : h, a, 1);
                  };
        },
        quickTo: function (t, e, i) {
            var r,
                s = _e.to(t, Pe(((r = {}), (r[e] = '+=0.1'), (r.paused = !0), (r.stagger = 0), r), i || {})),
                o = function (l, u, h) {
                    return s.resetTo(e, l, u, h);
                };
            return ((o.tween = s), o);
        },
        isTweening: function (t) {
            return ft.getTweensOf(t, !0).length > 0;
        },
        defaults: function (t) {
            return (t && t.ease && (t.ease = ji(t.ease, Er.ease)), Yo(Er, t || {}));
        },
        config: function (t) {
            return Yo(Ce, t || {});
        },
        registerEffect: function (t) {
            var e = t.name,
                i = t.effect,
                r = t.plugins,
                s = t.defaults,
                o = t.extendTimeline;
            ((r || '').split(',').forEach(function (a) {
                return a && !Se[a] && !ke[a] && ns(e + ' effect requires ' + a + ' plugin.');
            }),
                (_n[e] = function (a, l, u) {
                    return i(Le(a), Pe(l || {}, s), u);
                }),
                o &&
                    (se.prototype[e] = function (a, l, u) {
                        return this.add(_n[e](a, Je(l) ? l : (u = l) && {}, this), u);
                    }));
        },
        registerEase: function (t, e) {
            Z[t] = ji(e);
        },
        parseEase: function (t, e) {
            return arguments.length ? ji(t, e) : Z;
        },
        getById: function (t) {
            return ft.getById(t);
        },
        exportRoot: function (t, e) {
            t === void 0 && (t = {});
            var i = new se(t),
                r,
                s;
            for (
                i.smoothChildTiming = ce(t.smoothChildTiming),
                    ft.remove(i),
                    i._dp = 0,
                    i._time = i._tTime = ft._time,
                    r = ft._first;
                r;

            )
                ((s = r._next),
                    (e || !(!r._dur && r instanceof Et && r.vars.onComplete === r._targets[0])) &&
                        Ge(i, r, r._start - r._delay),
                    (r = s));
            return (Ge(ft, i, 0), i);
        },
        context: function (t, e) {
            return t ? new El(t, e) : ht;
        },
        matchMedia: function (t) {
            return new fh(t);
        },
        matchMediaRefresh: function () {
            return (
                Ki.forEach(function (t) {
                    var e = t.conditions,
                        i,
                        r;
                    for (r in e) e[r] && ((e[r] = !1), (i = 1));
                    i && t.revert();
                }) || Yn()
            );
        },
        addEventListener: function (t, e) {
            var i = Ns[t] || (Ns[t] = []);
            ~i.indexOf(e) || i.push(e);
        },
        removeEventListener: function (t, e) {
            var i = Ns[t],
                r = i && i.indexOf(e);
            r >= 0 && i.splice(r, 1);
        },
        utils: {
            wrap: Vu,
            wrapYoyo: Hu,
            distribute: sl,
            random: ol,
            snap: nl,
            normalize: Xu,
            getUnit: Gt,
            clamp: Bu,
            splitColor: cl,
            toArray: Le,
            selector: In,
            mapRange: ll,
            pipe: Yu,
            unitize: qu,
            interpolate: $u,
            shuffle: rl,
        },
        install: Ha,
        effects: _n,
        ticker: xe,
        updateRoot: se.updateRoot,
        plugins: Se,
        globalTimeline: ft,
        core: {
            PropTween: de,
            globals: $a,
            Tween: Et,
            Timeline: se,
            Animation: us,
            getCache: Ui,
            _removeLinkedListItem: un,
            reverting: function () {
                return Wt;
            },
            context: function (t) {
                return (t && ht && (ht.data.push(t), (t._ctx = ht)), ht);
            },
            suppressOverwrites: function (t) {
                return (lo = t);
            },
        },
    };
fe('to,from,fromTo,delayedCall,set,killTweensOf', function (n) {
    return (Zs[n] = Et[n]);
});
xe.add(se.updateRoot);
mr = Zs.to({}, {duration: 0});
var dh = function (t, e) {
        for (var i = t._pt; i && i.p !== e && i.op !== e && i.fp !== e; ) i = i._next;
        return i;
    },
    ph = function (t, e) {
        var i = t._targets,
            r,
            s,
            o;
        for (r in e)
            for (s = i.length; s--; )
                ((o = t._ptLookup[s][r]),
                    o && (o = o.d) && (o._pt && (o = dh(o, r)), o && o.modifier && o.modifier(e[r], t, i[s], r)));
    },
    wn = function (t, e) {
        return {
            name: t,
            headless: 1,
            rawVars: 1,
            init: function (r, s, o) {
                o._onInit = function (a) {
                    var l, u;
                    if (
                        (Ft(s) &&
                            ((l = {}),
                            fe(s, function (h) {
                                return (l[h] = 1);
                            }),
                            (s = l)),
                        e)
                    ) {
                        l = {};
                        for (u in s) l[u] = e(s[u]);
                        s = l;
                    }
                    ph(a, s);
                };
            },
        };
    },
    _e =
        Zs.registerPlugin(
            {
                name: 'attr',
                init: function (t, e, i, r, s) {
                    var o, a, l;
                    this.tween = i;
                    for (o in e)
                        ((l = t.getAttribute(o) || ''),
                            (a = this.add(t, 'setAttribute', (l || 0) + '', e[o], r, s, 0, 0, o)),
                            (a.op = o),
                            (a.b = l),
                            this._props.push(o));
                },
                render: function (t, e) {
                    for (var i = e._pt; i; ) (Wt ? i.set(i.t, i.p, i.b, i) : i.r(t, i.d), (i = i._next));
                },
            },
            {
                name: 'endArray',
                headless: 1,
                init: function (t, e) {
                    for (var i = e.length; i--; ) this.add(t, i, t[i] || 0, e[i], 0, 0, 0, 0, 0, 1);
                },
            },
            wn('roundProps', Bn),
            wn('modifiers'),
            wn('snap', nl),
        ) || Zs;
Et.version = se.version = _e.version = '3.13.0';
Va = 1;
ho() && Or();
Z.Power0;
Z.Power1;
Z.Power2;
Z.Power3;
Z.Power4;
Z.Linear;
Z.Quad;
Z.Cubic;
Z.Quart;
Z.Quint;
Z.Strong;
Z.Elastic;
Z.Back;
Z.SteppedEase;
Z.Bounce;
Z.Sine;
Z.Expo;
Z.Circ;
/*!
 * CSSPlugin 3.13.0
 * https://gsap.com
 *
 * Copyright 2008-2025, GreenSock. All rights reserved.
 * Subject to the terms at https://gsap.com/standard-license
 * @author: Jack Doyle, jack@greensock.com
 */ var Uo,
    bi,
    wr,
    xo,
    Hi,
    Go,
    To,
    _h = function () {
        return typeof window < 'u';
    },
    fi = {},
    Yi = 180 / Math.PI,
    Sr = Math.PI / 180,
    ur = Math.atan2,
    jo = 1e8,
    Eo = /([A-Z])/g,
    gh = /(left|right|width|margin|padding|x)/i,
    mh = /[\s,\(]\S/,
    je = {autoAlpha: 'opacity,visibility', scale: 'scaleX,scaleY', alpha: 'opacity'},
    qn = function (t, e) {
        return e.set(e.t, e.p, Math.round((e.s + e.c * t) * 1e4) / 1e4 + e.u, e);
    },
    yh = function (t, e) {
        return e.set(e.t, e.p, t === 1 ? e.e : Math.round((e.s + e.c * t) * 1e4) / 1e4 + e.u, e);
    },
    vh = function (t, e) {
        return e.set(e.t, e.p, t ? Math.round((e.s + e.c * t) * 1e4) / 1e4 + e.u : e.b, e);
    },
    wh = function (t, e) {
        var i = e.s + e.c * t;
        e.set(e.t, e.p, ~~(i + (i < 0 ? -0.5 : 0.5)) + e.u, e);
    },
    Cl = function (t, e) {
        return e.set(e.t, e.p, t ? e.e : e.b, e);
    },
    kl = function (t, e) {
        return e.set(e.t, e.p, t !== 1 ? e.b : e.e, e);
    },
    Sh = function (t, e, i) {
        return (t.style[e] = i);
    },
    bh = function (t, e, i) {
        return t.style.setProperty(e, i);
    },
    xh = function (t, e, i) {
        return (t._gsap[e] = i);
    },
    Th = function (t, e, i) {
        return (t._gsap.scaleX = t._gsap.scaleY = i);
    },
    Eh = function (t, e, i, r, s) {
        var o = t._gsap;
        ((o.scaleX = o.scaleY = i), o.renderTransform(s, o));
    },
    Ch = function (t, e, i, r, s) {
        var o = t._gsap;
        ((o[e] = i), o.renderTransform(s, o));
    },
    dt = 'transform',
    pe = dt + 'Origin',
    kh = function n(t, e) {
        var i = this,
            r = this.target,
            s = r.style,
            o = r._gsap;
        if (t in fi && s) {
            if (((this.tfm = this.tfm || {}), t !== 'transform'))
                ((t = je[t] || t),
                    ~t.indexOf(',')
                        ? t.split(',').forEach(function (a) {
                              return (i.tfm[a] = oi(r, a));
                          })
                        : (this.tfm[t] = o.x ? o[t] : oi(r, t)),
                    t === pe && (this.tfm.zOrigin = o.zOrigin));
            else
                return je.transform.split(',').forEach(function (a) {
                    return n.call(i, a, e);
                });
            if (this.props.indexOf(dt) >= 0) return;
            (o.svg && ((this.svgo = r.getAttribute('data-svg-origin')), this.props.push(pe, e, '')), (t = dt));
        }
        (s || e) && this.props.push(t, e, s[t]);
    },
    Pl = function (t) {
        t.translate && (t.removeProperty('translate'), t.removeProperty('scale'), t.removeProperty('rotate'));
    },
    Ph = function () {
        var t = this.props,
            e = this.target,
            i = e.style,
            r = e._gsap,
            s,
            o;
        for (s = 0; s < t.length; s += 3)
            t[s + 1]
                ? t[s + 1] === 2
                    ? e[t[s]](t[s + 2])
                    : (e[t[s]] = t[s + 2])
                : t[s + 2]
                  ? (i[t[s]] = t[s + 2])
                  : i.removeProperty(t[s].substr(0, 2) === '--' ? t[s] : t[s].replace(Eo, '-$1').toLowerCase());
        if (this.tfm) {
            for (o in this.tfm) r[o] = this.tfm[o];
            (r.svg && (r.renderTransform(), e.setAttribute('data-svg-origin', this.svgo || '')),
                (s = To()),
                (!s || !s.isStart) &&
                    !i[dt] &&
                    (Pl(i),
                    r.zOrigin && i[pe] && ((i[pe] += ' ' + r.zOrigin + 'px'), (r.zOrigin = 0), r.renderTransform()),
                    (r.uncache = 1)));
        }
    },
    Ol = function (t, e) {
        var i = {target: t, props: [], revert: Ph, save: kh};
        return (
            t._gsap || _e.core.getCache(t),
            e &&
                t.style &&
                t.nodeType &&
                e.split(',').forEach(function (r) {
                    return i.save(r);
                }),
            i
        );
    },
    Al,
    Xn = function (t, e) {
        var i = bi.createElementNS
            ? bi.createElementNS((e || 'http://www.w3.org/1999/xhtml').replace(/^https/, 'http'), t)
            : bi.createElement(t);
        return i && i.style ? i : bi.createElement(t);
    },
    Fe = function n(t, e, i) {
        var r = getComputedStyle(t);
        return (
            r[e] ||
            r.getPropertyValue(e.replace(Eo, '-$1').toLowerCase()) ||
            r.getPropertyValue(e) ||
            (!i && n(t, Ar(e) || e, 1)) ||
            ''
        );
    },
    Ko = 'O,Moz,ms,Ms,Webkit'.split(','),
    Ar = function (t, e, i) {
        var r = e || Hi,
            s = r.style,
            o = 5;
        if (t in s && !i) return t;
        for (t = t.charAt(0).toUpperCase() + t.substr(1); o-- && !(Ko[o] + t in s); );
        return o < 0 ? null : (o === 3 ? 'ms' : o >= 0 ? Ko[o] : '') + t;
    },
    Vn = function () {
        _h() &&
            window.document &&
            ((Uo = window),
            (bi = Uo.document),
            (wr = bi.documentElement),
            (Hi = Xn('div') || {style: {}}),
            Xn('div'),
            (dt = Ar(dt)),
            (pe = dt + 'Origin'),
            (Hi.style.cssText = 'border-width:0;line-height:0;position:absolute;padding:0'),
            (Al = !!Ar('perspective')),
            (To = _e.core.reverting),
            (xo = 1));
    },
    Qo = function (t) {
        var e = t.ownerSVGElement,
            i = Xn('svg', (e && e.getAttribute('xmlns')) || 'http://www.w3.org/2000/svg'),
            r = t.cloneNode(!0),
            s;
        ((r.style.display = 'block'), i.appendChild(r), wr.appendChild(i));
        try {
            s = r.getBBox();
        } catch {}
        return (i.removeChild(r), wr.removeChild(i), s);
    },
    Zo = function (t, e) {
        for (var i = e.length; i--; ) if (t.hasAttribute(e[i])) return t.getAttribute(e[i]);
    },
    Ml = function (t) {
        var e, i;
        try {
            e = t.getBBox();
        } catch {
            ((e = Qo(t)), (i = 1));
        }
        return (
            (e && (e.width || e.height)) || i || (e = Qo(t)),
            e && !e.width && !e.x && !e.y
                ? {x: +Zo(t, ['x', 'cx', 'x1']) || 0, y: +Zo(t, ['y', 'cy', 'y1']) || 0, width: 0, height: 0}
                : e
        );
    },
    Dl = function (t) {
        return !!(t.getCTM && (!t.parentNode || t.ownerSVGElement) && Ml(t));
    },
    tr = function (t, e) {
        if (e) {
            var i = t.style,
                r;
            (e in fi && e !== pe && (e = dt),
                i.removeProperty
                    ? ((r = e.substr(0, 2)),
                      (r === 'ms' || e.substr(0, 6) === 'webkit') && (e = '-' + e),
                      i.removeProperty(r === '--' ? e : e.replace(Eo, '-$1').toLowerCase()))
                    : i.removeAttribute(e));
        }
    },
    xi = function (t, e, i, r, s, o) {
        var a = new de(t._pt, e, i, 0, 1, o ? kl : Cl);
        return ((t._pt = a), (a.b = r), (a.e = s), t._props.push(i), a);
    },
    Jo = {deg: 1, rad: 1, turn: 1},
    Oh = {grid: 1, flex: 1},
    Mi = function n(t, e, i, r) {
        var s = parseFloat(i) || 0,
            o = (i + '').trim().substr((s + '').length) || 'px',
            a = Hi.style,
            l = gh.test(e),
            u = t.tagName.toLowerCase() === 'svg',
            h = (u ? 'client' : 'offset') + (l ? 'Width' : 'Height'),
            f = 100,
            d = r === 'px',
            c = r === '%',
            _,
            p,
            m,
            w;
        if (r === o || !s || Jo[r] || Jo[o]) return s;
        if (
            (o !== 'px' && !d && (s = n(t, e, i, 'px')),
            (w = t.getCTM && Dl(t)),
            (c || o === '%') && (fi[e] || ~e.indexOf('adius')))
        )
            return ((_ = w ? t.getBBox()[l ? 'width' : 'height'] : t[h]), wt(c ? (s / _) * f : (s / 100) * _));
        if (
            ((a[l ? 'width' : 'height'] = f + (d ? o : r)),
            (p = (r !== 'rem' && ~e.indexOf('adius')) || (r === 'em' && t.appendChild && !u) ? t : t.parentNode),
            w && (p = (t.ownerSVGElement || {}).parentNode),
            (!p || p === bi || !p.appendChild) && (p = bi.body),
            (m = p._gsap),
            m && c && m.width && l && m.time === xe.time && !m.uncache)
        )
            return wt((s / m.width) * f);
        if (c && (e === 'height' || e === 'width')) {
            var b = t.style[e];
            ((t.style[e] = f + r), (_ = t[h]), b ? (t.style[e] = b) : tr(t, e));
        } else
            ((c || o === '%') && !Oh[Fe(p, 'display')] && (a.position = Fe(t, 'position')),
                p === t && (a.position = 'static'),
                p.appendChild(Hi),
                (_ = Hi[h]),
                p.removeChild(Hi),
                (a.position = 'absolute'));
        return (
            l && c && ((m = Ui(p)), (m.time = xe.time), (m.width = p[h])),
            wt(d ? (_ * s) / f : _ && s ? (f / _) * s : 0)
        );
    },
    oi = function (t, e, i, r) {
        var s;
        return (
            xo || Vn(),
            e in je && e !== 'transform' && ((e = je[e]), ~e.indexOf(',') && (e = e.split(',')[0])),
            fi[e] && e !== 'transform'
                ? ((s = cs(t, r)),
                  (s = e !== 'transformOrigin' ? s[e] : s.svg ? s.origin : tn(Fe(t, pe)) + ' ' + s.zOrigin + 'px'))
                : ((s = t.style[e]),
                  (!s || s === 'auto' || r || ~(s + '').indexOf('calc(')) &&
                      (s = (Js[e] && Js[e](t, e, i)) || Fe(t, e) || Ga(t, e) || (e === 'opacity' ? 1 : 0))),
            i && !~(s + '').trim().indexOf(' ') ? Mi(t, e, s, i) + i : s
        );
    },
    Ah = function (t, e, i, r) {
        if (!i || i === 'none') {
            var s = Ar(e, t, 1),
                o = s && Fe(t, s, 1);
            o && o !== i ? ((e = s), (i = o)) : e === 'borderColor' && (i = Fe(t, 'borderTopColor'));
        }
        var a = new de(this._pt, t.style, e, 0, 1, xl),
            l = 0,
            u = 0,
            h,
            f,
            d,
            c,
            _,
            p,
            m,
            w,
            b,
            E,
            v,
            y;
        if (
            ((a.b = i),
            (a.e = r),
            (i += ''),
            (r += ''),
            r.substring(0, 6) === 'var(--' && (r = Fe(t, r.substring(4, r.indexOf(')')))),
            r === 'auto' && ((p = t.style[e]), (t.style[e] = r), (r = Fe(t, e) || r), p ? (t.style[e] = p) : tr(t, e)),
            (h = [i, r]),
            dl(h),
            (i = h[0]),
            (r = h[1]),
            (d = i.match(gr) || []),
            (y = r.match(gr) || []),
            y.length)
        ) {
            for (; (f = gr.exec(r)); )
                ((m = f[0]),
                    (b = r.substring(l, f.index)),
                    _ ? (_ = (_ + 1) % 5) : (b.substr(-5) === 'rgba(' || b.substr(-5) === 'hsla(') && (_ = 1),
                    m !== (p = d[u++] || '') &&
                        ((c = parseFloat(p) || 0),
                        (v = p.substr((c + '').length)),
                        m.charAt(1) === '=' && (m = vr(c, m) + v),
                        (w = parseFloat(m)),
                        (E = m.substr((w + '').length)),
                        (l = gr.lastIndex - E.length),
                        E || ((E = E || Ce.units[e] || v), l === r.length && ((r += E), (a.e += E))),
                        v !== E && (c = Mi(t, e, p, E) || 0),
                        (a._pt = {
                            _next: a._pt,
                            p: b || u === 1 ? b : ',',
                            s: c,
                            c: w - c,
                            m: (_ && _ < 4) || e === 'zIndex' ? Math.round : 0,
                        })));
            a.c = l < r.length ? r.substring(l, r.length) : '';
        } else a.r = e === 'display' && r === 'none' ? kl : Cl;
        return (qa.test(r) && (a.e = 0), (this._pt = a), a);
    },
    ta = {top: '0%', bottom: '100%', left: '0%', right: '100%', center: '50%'},
    Mh = function (t) {
        var e = t.split(' '),
            i = e[0],
            r = e[1] || '50%';
        return (
            (i === 'top' || i === 'bottom' || r === 'left' || r === 'right') && ((t = i), (i = r), (r = t)),
            (e[0] = ta[i] || i),
            (e[1] = ta[r] || r),
            e.join(' ')
        );
    },
    Dh = function (t, e) {
        if (e.tween && e.tween._time === e.tween._dur) {
            var i = e.t,
                r = i.style,
                s = e.u,
                o = i._gsap,
                a,
                l,
                u;
            if (s === 'all' || s === !0) ((r.cssText = ''), (l = 1));
            else
                for (s = s.split(','), u = s.length; --u > -1; )
                    ((a = s[u]), fi[a] && ((l = 1), (a = a === 'transformOrigin' ? pe : dt)), tr(i, a));
            l &&
                (tr(i, dt),
                o &&
                    (o.svg && i.removeAttribute('transform'),
                    (r.scale = r.rotate = r.translate = 'none'),
                    cs(i, 1),
                    (o.uncache = 1),
                    Pl(r)));
        }
    },
    Js = {
        clearProps: function (t, e, i, r, s) {
            if (s.data !== 'isFromStart') {
                var o = (t._pt = new de(t._pt, e, i, 0, 0, Dh));
                return ((o.u = r), (o.pr = -10), (o.tween = s), t._props.push(i), 1);
            }
        },
    },
    hs = [1, 0, 0, 1, 0, 0],
    Rl = {},
    Ll = function (t) {
        return t === 'matrix(1, 0, 0, 1, 0, 0)' || t === 'none' || !t;
    },
    ea = function (t) {
        var e = Fe(t, dt);
        return Ll(e) ? hs : e.substr(7).match(Ya).map(wt);
    },
    Co = function (t, e) {
        var i = t._gsap || Ui(t),
            r = t.style,
            s = ea(t),
            o,
            a,
            l,
            u;
        return i.svg && t.getAttribute('transform')
            ? ((l = t.transform.baseVal.consolidate().matrix),
              (s = [l.a, l.b, l.c, l.d, l.e, l.f]),
              s.join(',') === '1,0,0,1,0,0' ? hs : s)
            : (s === hs &&
                  !t.offsetParent &&
                  t !== wr &&
                  !i.svg &&
                  ((l = r.display),
                  (r.display = 'block'),
                  (o = t.parentNode),
                  (!o || (!t.offsetParent && !t.getBoundingClientRect().width)) &&
                      ((u = 1), (a = t.nextElementSibling), wr.appendChild(t)),
                  (s = ea(t)),
                  l ? (r.display = l) : tr(t, 'display'),
                  u && (a ? o.insertBefore(t, a) : o ? o.appendChild(t) : wr.removeChild(t))),
              e && s.length > 6 ? [s[0], s[1], s[4], s[5], s[12], s[13]] : s);
    },
    Hn = function (t, e, i, r, s, o) {
        var a = t._gsap,
            l = s || Co(t, !0),
            u = a.xOrigin || 0,
            h = a.yOrigin || 0,
            f = a.xOffset || 0,
            d = a.yOffset || 0,
            c = l[0],
            _ = l[1],
            p = l[2],
            m = l[3],
            w = l[4],
            b = l[5],
            E = e.split(' '),
            v = parseFloat(E[0]) || 0,
            y = parseFloat(E[1]) || 0,
            T,
            x,
            C,
            k;
        (i
            ? l !== hs &&
              (x = c * m - _ * p) &&
              ((C = v * (m / x) + y * (-p / x) + (p * b - m * w) / x),
              (k = v * (-_ / x) + y * (c / x) - (c * b - _ * w) / x),
              (v = C),
              (y = k))
            : ((T = Ml(t)),
              (v = T.x + (~E[0].indexOf('%') ? (v / 100) * T.width : v)),
              (y = T.y + (~(E[1] || E[0]).indexOf('%') ? (y / 100) * T.height : y))),
            r || (r !== !1 && a.smooth)
                ? ((w = v - u),
                  (b = y - h),
                  (a.xOffset = f + (w * c + b * p) - w),
                  (a.yOffset = d + (w * _ + b * m) - b))
                : (a.xOffset = a.yOffset = 0),
            (a.xOrigin = v),
            (a.yOrigin = y),
            (a.smooth = !!r),
            (a.origin = e),
            (a.originIsAbsolute = !!i),
            (t.style[pe] = '0px 0px'),
            o &&
                (xi(o, a, 'xOrigin', u, v),
                xi(o, a, 'yOrigin', h, y),
                xi(o, a, 'xOffset', f, a.xOffset),
                xi(o, a, 'yOffset', d, a.yOffset)),
            t.setAttribute('data-svg-origin', v + ' ' + y));
    },
    cs = function (t, e) {
        var i = t._gsap || new ml(t);
        if ('x' in i && !e && !i.uncache) return i;
        var r = t.style,
            s = i.scaleX < 0,
            o = 'px',
            a = 'deg',
            l = getComputedStyle(t),
            u = Fe(t, pe) || '0',
            h,
            f,
            d,
            c,
            _,
            p,
            m,
            w,
            b,
            E,
            v,
            y,
            T,
            x,
            C,
            k,
            P,
            z,
            O,
            D,
            I,
            W,
            B,
            R,
            H,
            X,
            g,
            K,
            ot,
            kt,
            lt,
            zt;
        return (
            (h = f = d = p = m = w = b = E = v = 0),
            (c = _ = 1),
            (i.svg = !!(t.getCTM && Dl(t))),
            l.translate &&
                ((l.translate !== 'none' || l.scale !== 'none' || l.rotate !== 'none') &&
                    (r[dt] =
                        (l.translate !== 'none'
                            ? 'translate3d(' + (l.translate + ' 0 0').split(' ').slice(0, 3).join(', ') + ') '
                            : '') +
                        (l.rotate !== 'none' ? 'rotate(' + l.rotate + ') ' : '') +
                        (l.scale !== 'none' ? 'scale(' + l.scale.split(' ').join(',') + ') ' : '') +
                        (l[dt] !== 'none' ? l[dt] : '')),
                (r.scale = r.rotate = r.translate = 'none')),
            (x = Co(t, i.svg)),
            i.svg &&
                (i.uncache
                    ? ((H = t.getBBox()), (u = i.xOrigin - H.x + 'px ' + (i.yOrigin - H.y) + 'px'), (R = ''))
                    : (R = !e && t.getAttribute('data-svg-origin')),
                Hn(t, R || u, !!R || i.originIsAbsolute, i.smooth !== !1, x)),
            (y = i.xOrigin || 0),
            (T = i.yOrigin || 0),
            x !== hs &&
                ((z = x[0]),
                (O = x[1]),
                (D = x[2]),
                (I = x[3]),
                (h = W = x[4]),
                (f = B = x[5]),
                x.length === 6
                    ? ((c = Math.sqrt(z * z + O * O)),
                      (_ = Math.sqrt(I * I + D * D)),
                      (p = z || O ? ur(O, z) * Yi : 0),
                      (b = D || I ? ur(D, I) * Yi + p : 0),
                      b && (_ *= Math.abs(Math.cos(b * Sr))),
                      i.svg && ((h -= y - (y * z + T * D)), (f -= T - (y * O + T * I))))
                    : ((zt = x[6]),
                      (kt = x[7]),
                      (g = x[8]),
                      (K = x[9]),
                      (ot = x[10]),
                      (lt = x[11]),
                      (h = x[12]),
                      (f = x[13]),
                      (d = x[14]),
                      (C = ur(zt, ot)),
                      (m = C * Yi),
                      C &&
                          ((k = Math.cos(-C)),
                          (P = Math.sin(-C)),
                          (R = W * k + g * P),
                          (H = B * k + K * P),
                          (X = zt * k + ot * P),
                          (g = W * -P + g * k),
                          (K = B * -P + K * k),
                          (ot = zt * -P + ot * k),
                          (lt = kt * -P + lt * k),
                          (W = R),
                          (B = H),
                          (zt = X)),
                      (C = ur(-D, ot)),
                      (w = C * Yi),
                      C &&
                          ((k = Math.cos(-C)),
                          (P = Math.sin(-C)),
                          (R = z * k - g * P),
                          (H = O * k - K * P),
                          (X = D * k - ot * P),
                          (lt = I * P + lt * k),
                          (z = R),
                          (O = H),
                          (D = X)),
                      (C = ur(O, z)),
                      (p = C * Yi),
                      C &&
                          ((k = Math.cos(C)),
                          (P = Math.sin(C)),
                          (R = z * k + O * P),
                          (H = W * k + B * P),
                          (O = O * k - z * P),
                          (B = B * k - W * P),
                          (z = R),
                          (W = H)),
                      m && Math.abs(m) + Math.abs(p) > 359.9 && ((m = p = 0), (w = 180 - w)),
                      (c = wt(Math.sqrt(z * z + O * O + D * D))),
                      (_ = wt(Math.sqrt(B * B + zt * zt))),
                      (C = ur(W, B)),
                      (b = Math.abs(C) > 2e-4 ? C * Yi : 0),
                      (v = lt ? 1 / (lt < 0 ? -lt : lt) : 0)),
                i.svg &&
                    ((R = t.getAttribute('transform')),
                    (i.forceCSS = t.setAttribute('transform', '') || !Ll(Fe(t, dt))),
                    R && t.setAttribute('transform', R))),
            Math.abs(b) > 90 &&
                Math.abs(b) < 270 &&
                (s
                    ? ((c *= -1), (b += p <= 0 ? 180 : -180), (p += p <= 0 ? 180 : -180))
                    : ((_ *= -1), (b += b <= 0 ? 180 : -180))),
            (e = e || i.uncache),
            (i.x =
                h -
                ((i.xPercent =
                    h && ((!e && i.xPercent) || (Math.round(t.offsetWidth / 2) === Math.round(-h) ? -50 : 0)))
                    ? (t.offsetWidth * i.xPercent) / 100
                    : 0) +
                o),
            (i.y =
                f -
                ((i.yPercent =
                    f && ((!e && i.yPercent) || (Math.round(t.offsetHeight / 2) === Math.round(-f) ? -50 : 0)))
                    ? (t.offsetHeight * i.yPercent) / 100
                    : 0) +
                o),
            (i.z = d + o),
            (i.scaleX = wt(c)),
            (i.scaleY = wt(_)),
            (i.rotation = wt(p) + a),
            (i.rotationX = wt(m) + a),
            (i.rotationY = wt(w) + a),
            (i.skewX = b + a),
            (i.skewY = E + a),
            (i.transformPerspective = v + o),
            (i.zOrigin = parseFloat(u.split(' ')[2]) || (!e && i.zOrigin) || 0) && (r[pe] = tn(u)),
            (i.xOffset = i.yOffset = 0),
            (i.force3D = Ce.force3D),
            (i.renderTransform = i.svg ? Lh : Al ? Fl : Rh),
            (i.uncache = 0),
            i
        );
    },
    tn = function (t) {
        return (t = t.split(' '))[0] + ' ' + t[1];
    },
    Sn = function (t, e, i) {
        var r = Gt(e);
        return wt(parseFloat(e) + parseFloat(Mi(t, 'x', i + 'px', r))) + r;
    },
    Rh = function (t, e) {
        ((e.z = '0px'), (e.rotationY = e.rotationX = '0deg'), (e.force3D = 0), Fl(t, e));
    },
    Bi = '0deg',
    zr = '0px',
    Wi = ') ',
    Fl = function (t, e) {
        var i = e || this,
            r = i.xPercent,
            s = i.yPercent,
            o = i.x,
            a = i.y,
            l = i.z,
            u = i.rotation,
            h = i.rotationY,
            f = i.rotationX,
            d = i.skewX,
            c = i.skewY,
            _ = i.scaleX,
            p = i.scaleY,
            m = i.transformPerspective,
            w = i.force3D,
            b = i.target,
            E = i.zOrigin,
            v = '',
            y = (w === 'auto' && t && t !== 1) || w === !0;
        if (E && (f !== Bi || h !== Bi)) {
            var T = parseFloat(h) * Sr,
                x = Math.sin(T),
                C = Math.cos(T),
                k;
            ((T = parseFloat(f) * Sr),
                (k = Math.cos(T)),
                (o = Sn(b, o, x * k * -E)),
                (a = Sn(b, a, -Math.sin(T) * -E)),
                (l = Sn(b, l, C * k * -E + E)));
        }
        (m !== zr && (v += 'perspective(' + m + Wi),
            (r || s) && (v += 'translate(' + r + '%, ' + s + '%) '),
            (y || o !== zr || a !== zr || l !== zr) &&
                (v +=
                    l !== zr || y ? 'translate3d(' + o + ', ' + a + ', ' + l + ') ' : 'translate(' + o + ', ' + a + Wi),
            u !== Bi && (v += 'rotate(' + u + Wi),
            h !== Bi && (v += 'rotateY(' + h + Wi),
            f !== Bi && (v += 'rotateX(' + f + Wi),
            (d !== Bi || c !== Bi) && (v += 'skew(' + d + ', ' + c + Wi),
            (_ !== 1 || p !== 1) && (v += 'scale(' + _ + ', ' + p + Wi),
            (b.style[dt] = v || 'translate(0, 0)'));
    },
    Lh = function (t, e) {
        var i = e || this,
            r = i.xPercent,
            s = i.yPercent,
            o = i.x,
            a = i.y,
            l = i.rotation,
            u = i.skewX,
            h = i.skewY,
            f = i.scaleX,
            d = i.scaleY,
            c = i.target,
            _ = i.xOrigin,
            p = i.yOrigin,
            m = i.xOffset,
            w = i.yOffset,
            b = i.forceCSS,
            E = parseFloat(o),
            v = parseFloat(a),
            y,
            T,
            x,
            C,
            k;
        ((l = parseFloat(l)),
            (u = parseFloat(u)),
            (h = parseFloat(h)),
            h && ((h = parseFloat(h)), (u += h), (l += h)),
            l || u
                ? ((l *= Sr),
                  (u *= Sr),
                  (y = Math.cos(l) * f),
                  (T = Math.sin(l) * f),
                  (x = Math.sin(l - u) * -d),
                  (C = Math.cos(l - u) * d),
                  u &&
                      ((h *= Sr),
                      (k = Math.tan(u - h)),
                      (k = Math.sqrt(1 + k * k)),
                      (x *= k),
                      (C *= k),
                      h && ((k = Math.tan(h)), (k = Math.sqrt(1 + k * k)), (y *= k), (T *= k))),
                  (y = wt(y)),
                  (T = wt(T)),
                  (x = wt(x)),
                  (C = wt(C)))
                : ((y = f), (C = d), (T = x = 0)),
            ((E && !~(o + '').indexOf('px')) || (v && !~(a + '').indexOf('px'))) &&
                ((E = Mi(c, 'x', o, 'px')), (v = Mi(c, 'y', a, 'px'))),
            (_ || p || m || w) && ((E = wt(E + _ - (_ * y + p * x) + m)), (v = wt(v + p - (_ * T + p * C) + w))),
            (r || s) && ((k = c.getBBox()), (E = wt(E + (r / 100) * k.width)), (v = wt(v + (s / 100) * k.height))),
            (k = 'matrix(' + y + ',' + T + ',' + x + ',' + C + ',' + E + ',' + v + ')'),
            c.setAttribute('transform', k),
            b && (c.style[dt] = k));
    },
    Fh = function (t, e, i, r, s) {
        var o = 360,
            a = Ft(s),
            l = parseFloat(s) * (a && ~s.indexOf('rad') ? Yi : 1),
            u = l - r,
            h = r + u + 'deg',
            f,
            d;
        return (
            a &&
                ((f = s.split('_')[1]),
                f === 'short' && ((u %= o), u !== u % (o / 2) && (u += u < 0 ? o : -o)),
                f === 'cw' && u < 0
                    ? (u = ((u + o * jo) % o) - ~~(u / o) * o)
                    : f === 'ccw' && u > 0 && (u = ((u - o * jo) % o) - ~~(u / o) * o)),
            (t._pt = d = new de(t._pt, e, i, r, u, yh)),
            (d.e = h),
            (d.u = 'deg'),
            t._props.push(i),
            d
        );
    },
    ia = function (t, e) {
        for (var i in e) t[i] = e[i];
        return t;
    },
    zh = function (t, e, i) {
        var r = ia({}, i._gsap),
            s = 'perspective,force3D,transformOrigin,svgOrigin',
            o = i.style,
            a,
            l,
            u,
            h,
            f,
            d,
            c,
            _;
        r.svg
            ? ((u = i.getAttribute('transform')),
              i.setAttribute('transform', ''),
              (o[dt] = e),
              (a = cs(i, 1)),
              tr(i, dt),
              i.setAttribute('transform', u))
            : ((u = getComputedStyle(i)[dt]), (o[dt] = e), (a = cs(i, 1)), (o[dt] = u));
        for (l in fi)
            ((u = r[l]),
                (h = a[l]),
                u !== h &&
                    s.indexOf(l) < 0 &&
                    ((c = Gt(u)),
                    (_ = Gt(h)),
                    (f = c !== _ ? Mi(i, l, u, _) : parseFloat(u)),
                    (d = parseFloat(h)),
                    (t._pt = new de(t._pt, a, l, f, d - f, qn)),
                    (t._pt.u = _ || 0),
                    t._props.push(l)));
        ia(a, r);
    };
fe('padding,margin,Width,Radius', function (n, t) {
    var e = 'Top',
        i = 'Right',
        r = 'Bottom',
        s = 'Left',
        o = (t < 3 ? [e, i, r, s] : [e + s, e + i, r + i, r + s]).map(function (a) {
            return t < 2 ? n + a : 'border' + a + n;
        });
    Js[t > 1 ? 'border' + n : n] = function (a, l, u, h, f) {
        var d, c;
        if (arguments.length < 4)
            return (
                (d = o.map(function (_) {
                    return oi(a, _, u);
                })),
                (c = d.join(' ')),
                c.split(d[0]).length === 5 ? d[0] : c
            );
        ((d = (h + '').split(' ')),
            (c = {}),
            o.forEach(function (_, p) {
                return (c[_] = d[p] = d[p] || d[((p - 1) / 2) | 0]);
            }),
            a.init(l, c, f));
    };
});
var zl = {
    name: 'css',
    register: Vn,
    targetTest: function (t) {
        return t.style && t.nodeType;
    },
    init: function (t, e, i, r, s) {
        var o = this._props,
            a = t.style,
            l = i.vars.startAt,
            u,
            h,
            f,
            d,
            c,
            _,
            p,
            m,
            w,
            b,
            E,
            v,
            y,
            T,
            x,
            C;
        (xo || Vn(), (this.styles = this.styles || Ol(t)), (C = this.styles.props), (this.tween = i));
        for (p in e)
            if (p !== 'autoRound' && ((h = e[p]), !(Se[p] && yl(p, e, i, r, t, s)))) {
                if (
                    ((c = typeof h),
                    (_ = Js[p]),
                    c === 'function' && ((h = h.call(i, r, t, s)), (c = typeof h)),
                    c === 'string' && ~h.indexOf('random(') && (h = as(h)),
                    _)
                )
                    _(this, t, p, h, i) && (x = 1);
                else if (p.substr(0, 2) === '--')
                    ((u = (getComputedStyle(t).getPropertyValue(p) + '').trim()),
                        (h += ''),
                        (Pi.lastIndex = 0),
                        Pi.test(u) || ((m = Gt(u)), (w = Gt(h))),
                        w ? m !== w && (u = Mi(t, p, u, w) + w) : m && (h += m),
                        this.add(a, 'setProperty', u, h, r, s, 0, 0, p),
                        o.push(p),
                        C.push(p, 0, a[p]));
                else if (c !== 'undefined') {
                    if (
                        (l && p in l
                            ? ((u = typeof l[p] == 'function' ? l[p].call(i, r, t, s) : l[p]),
                              Ft(u) && ~u.indexOf('random(') && (u = as(u)),
                              Gt(u + '') || u === 'auto' || (u += Ce.units[p] || Gt(oi(t, p)) || ''),
                              (u + '').charAt(1) === '=' && (u = oi(t, p)))
                            : (u = oi(t, p)),
                        (d = parseFloat(u)),
                        (b = c === 'string' && h.charAt(1) === '=' && h.substr(0, 2)),
                        b && (h = h.substr(2)),
                        (f = parseFloat(h)),
                        p in je &&
                            (p === 'autoAlpha' &&
                                (d === 1 && oi(t, 'visibility') === 'hidden' && f && (d = 0),
                                C.push('visibility', 0, a.visibility),
                                xi(this, a, 'visibility', d ? 'inherit' : 'hidden', f ? 'inherit' : 'hidden', !f)),
                            p !== 'scale' &&
                                p !== 'transform' &&
                                ((p = je[p]), ~p.indexOf(',') && (p = p.split(',')[0]))),
                        (E = p in fi),
                        E)
                    ) {
                        if (
                            (this.styles.save(p),
                            c === 'string' &&
                                h.substring(0, 6) === 'var(--' &&
                                ((h = Fe(t, h.substring(4, h.indexOf(')')))), (f = parseFloat(h))),
                            v ||
                                ((y = t._gsap),
                                (y.renderTransform && !e.parseTransform) || cs(t, e.parseTransform),
                                (T = e.smoothOrigin !== !1 && y.smooth),
                                (v = this._pt = new de(this._pt, a, dt, 0, 1, y.renderTransform, y, 0, -1)),
                                (v.dep = 1)),
                            p === 'scale')
                        )
                            ((this._pt = new de(
                                this._pt,
                                y,
                                'scaleY',
                                y.scaleY,
                                (b ? vr(y.scaleY, b + f) : f) - y.scaleY || 0,
                                qn,
                            )),
                                (this._pt.u = 0),
                                o.push('scaleY', p),
                                (p += 'X'));
                        else if (p === 'transformOrigin') {
                            (C.push(pe, 0, a[pe]),
                                (h = Mh(h)),
                                y.svg
                                    ? Hn(t, h, 0, T, 0, this)
                                    : ((w = parseFloat(h.split(' ')[2]) || 0),
                                      w !== y.zOrigin && xi(this, y, 'zOrigin', y.zOrigin, w),
                                      xi(this, a, p, tn(u), tn(h))));
                            continue;
                        } else if (p === 'svgOrigin') {
                            Hn(t, h, 1, T, 0, this);
                            continue;
                        } else if (p in Rl) {
                            Fh(this, y, p, d, b ? vr(d, b + h) : h);
                            continue;
                        } else if (p === 'smoothOrigin') {
                            xi(this, y, 'smooth', y.smooth, h);
                            continue;
                        } else if (p === 'force3D') {
                            y[p] = h;
                            continue;
                        } else if (p === 'transform') {
                            zh(this, h, t);
                            continue;
                        }
                    } else p in a || (p = Ar(p) || p);
                    if (E || ((f || f === 0) && (d || d === 0) && !mh.test(h) && p in a))
                        ((m = (u + '').substr((d + '').length)),
                            f || (f = 0),
                            (w = Gt(h) || (p in Ce.units ? Ce.units[p] : m)),
                            m !== w && (d = Mi(t, p, u, w)),
                            (this._pt = new de(
                                this._pt,
                                E ? y : a,
                                p,
                                d,
                                (b ? vr(d, b + f) : f) - d,
                                !E && (w === 'px' || p === 'zIndex') && e.autoRound !== !1 ? wh : qn,
                            )),
                            (this._pt.u = w || 0),
                            m !== w && w !== '%' && ((this._pt.b = u), (this._pt.r = vh)));
                    else if (p in a) Ah.call(this, t, p, u, b ? b + h : h);
                    else if (p in t) this.add(t, p, u || t[p], b ? b + h : h, r, s);
                    else if (p !== 'parseTransform') {
                        fo(p, h);
                        continue;
                    }
                    (E ||
                        (p in a
                            ? C.push(p, 0, a[p])
                            : typeof t[p] == 'function'
                              ? C.push(p, 2, t[p]())
                              : C.push(p, 1, u || t[p])),
                        o.push(p));
                }
            }
        x && Tl(this);
    },
    render: function (t, e) {
        if (e.tween._time || !To()) for (var i = e._pt; i; ) (i.r(t, i.d), (i = i._next));
        else e.styles.revert();
    },
    get: oi,
    aliases: je,
    getSetter: function (t, e, i) {
        var r = je[e];
        return (
            r && r.indexOf(',') < 0 && (e = r),
            e in fi && e !== pe && (t._gsap.x || oi(t, 'x'))
                ? i && Go === i
                    ? e === 'scale'
                        ? Th
                        : xh
                    : (Go = i || {}) && (e === 'scale' ? Eh : Ch)
                : t.style && !uo(t.style[e])
                  ? Sh
                  : ~e.indexOf('-')
                    ? bh
                    : So(t, e)
        );
    },
    core: {_removeProperty: tr, _getMatrix: Co},
};
_e.utils.checkPrefix = Ar;
_e.core.getStyleSaver = Ol;
(function (n, t, e, i) {
    var r = fe(n + ',' + t + ',' + e, function (s) {
        fi[s] = 1;
    });
    (fe(t, function (s) {
        ((Ce.units[s] = 'deg'), (Rl[s] = 1));
    }),
        (je[r[13]] = n + ',' + t),
        fe(i, function (s) {
            var o = s.split(':');
            je[o[1]] = r[o[0]];
        }));
})(
    'x,y,z,scale,scaleX,scaleY,xPercent,yPercent',
    'rotation,rotationX,rotationY,skewX,skewY',
    'transform,transformOrigin,svgOrigin,force3D,smoothOrigin,transformPerspective',
    '0:translateX,1:translateY,2:translateZ,8:rotate,8:rotationZ,8:rotateZ,9:rotateX,10:rotateY',
);
fe('x,y,z,top,right,bottom,left,width,height,fontSize,padding,margin,perspective', function (n) {
    Ce.units[n] = 'px';
});
_e.registerPlugin(zl);
var it = _e.registerPlugin(zl) || _e;
it.core.Tween;
function Nh(n, t) {
    for (var e = 0; e < t.length; e++) {
        var i = t[e];
        ((i.enumerable = i.enumerable || !1),
            (i.configurable = !0),
            'value' in i && (i.writable = !0),
            Object.defineProperty(n, i.key, i));
    }
}
function Ih(n, t, e) {
    return (t && Nh(n.prototype, t), n);
}
/*!
 * Observer 3.13.0
 * https://gsap.com
 *
 * @license Copyright 2008-2025, GreenSock. All rights reserved.
 * Subject to the terms at https://gsap.com/standard-license
 * @author: Jack Doyle, jack@greensock.com
 */ var Bt,
    Is,
    Te,
    Ti,
    Ei,
    br,
    Nl,
    qi,
    Kr,
    Il,
    li,
    qe,
    Bl,
    Wl = function () {
        return Bt || (typeof window < 'u' && (Bt = window.gsap) && Bt.registerPlugin && Bt);
    },
    Yl = 1,
    yr = [],
    G = [],
    Ze = [],
    Qr = Date.now,
    $n = function (t, e) {
        return e;
    },
    Bh = function () {
        var t = Kr.core,
            e = t.bridge || {},
            i = t._scrollers,
            r = t._proxies;
        (i.push.apply(i, G),
            r.push.apply(r, Ze),
            (G = i),
            (Ze = r),
            ($n = function (o, a) {
                return e[o](a);
            }));
    },
    Oi = function (t, e) {
        return ~Ze.indexOf(t) && Ze[Ze.indexOf(t) + 1][e];
    },
    Zr = function (t) {
        return !!~Il.indexOf(t);
    },
    te = function (t, e, i, r, s) {
        return t.addEventListener(e, i, {passive: r !== !1, capture: !!s});
    },
    Jt = function (t, e, i, r) {
        return t.removeEventListener(e, i, !!r);
    },
    Ss = 'scrollLeft',
    bs = 'scrollTop',
    Un = function () {
        return (li && li.isPressed) || G.cache++;
    },
    en = function (t, e) {
        var i = function r(s) {
            if (s || s === 0) {
                Yl && (Te.history.scrollRestoration = 'manual');
                var o = li && li.isPressed;
                ((s = r.v = Math.round(s) || (li && li.iOS ? 1 : 0)), t(s), (r.cacheID = G.cache), o && $n('ss', s));
            } else (e || G.cache !== r.cacheID || $n('ref')) && ((r.cacheID = G.cache), (r.v = t()));
            return r.v + r.offset;
        };
        return ((i.offset = 0), t && i);
    },
    ne = {
        s: Ss,
        p: 'left',
        p2: 'Left',
        os: 'right',
        os2: 'Right',
        d: 'width',
        d2: 'Width',
        a: 'x',
        sc: en(function (n) {
            return arguments.length ? Te.scrollTo(n, At.sc()) : Te.pageXOffset || Ti[Ss] || Ei[Ss] || br[Ss] || 0;
        }),
    },
    At = {
        s: bs,
        p: 'top',
        p2: 'Top',
        os: 'bottom',
        os2: 'Bottom',
        d: 'height',
        d2: 'Height',
        a: 'y',
        op: ne,
        sc: en(function (n) {
            return arguments.length ? Te.scrollTo(ne.sc(), n) : Te.pageYOffset || Ti[bs] || Ei[bs] || br[bs] || 0;
        }),
    },
    he = function (t, e) {
        return (
            ((e && e._ctx && e._ctx.selector) || Bt.utils.toArray)(t)[0] ||
            (typeof t == 'string' && Bt.config().nullTargetWarn !== !1 ? console.warn('Element not found:', t) : null)
        );
    },
    Wh = function (t, e) {
        for (var i = e.length; i--; ) if (e[i] === t || e[i].contains(t)) return !0;
        return !1;
    },
    Di = function (t, e) {
        var i = e.s,
            r = e.sc;
        Zr(t) && (t = Ti.scrollingElement || Ei);
        var s = G.indexOf(t),
            o = r === At.sc ? 1 : 2;
        (!~s && (s = G.push(t) - 1), G[s + o] || te(t, 'scroll', Un));
        var a = G[s + o],
            l =
                a ||
                (G[s + o] =
                    en(Oi(t, i), !0) ||
                    (Zr(t)
                        ? r
                        : en(function (u) {
                              return arguments.length ? (t[i] = u) : t[i];
                          })));
        return ((l.target = t), a || (l.smooth = Bt.getProperty(t, 'scrollBehavior') === 'smooth'), l);
    },
    Gn = function (t, e, i) {
        var r = t,
            s = t,
            o = Qr(),
            a = o,
            l = e || 50,
            u = Math.max(500, l * 3),
            h = function (_, p) {
                var m = Qr();
                p || m - o > l
                    ? ((s = r), (r = _), (a = o), (o = m))
                    : i
                      ? (r += _)
                      : (r = s + ((_ - s) / (m - a)) * (o - a));
            },
            f = function () {
                ((s = r = i ? 0 : r), (a = o = 0));
            },
            d = function (_) {
                var p = a,
                    m = s,
                    w = Qr();
                return (
                    (_ || _ === 0) && _ !== r && h(_),
                    o === a || w - a > u ? 0 : ((r + (i ? m : -m)) / ((i ? w : o) - p)) * 1e3
                );
            };
        return {update: h, reset: f, getVelocity: d};
    },
    Nr = function (t, e) {
        return (e && !t._gsapAllow && t.preventDefault(), t.changedTouches ? t.changedTouches[0] : t);
    },
    ra = function (t) {
        var e = Math.max.apply(Math, t),
            i = Math.min.apply(Math, t);
        return Math.abs(e) >= Math.abs(i) ? e : i;
    },
    ql = function () {
        ((Kr = Bt.core.globals().ScrollTrigger), Kr && Kr.core && Bh());
    },
    Xl = function (t) {
        return (
            (Bt = t || Wl()),
            !Is &&
                Bt &&
                typeof document < 'u' &&
                document.body &&
                ((Te = window),
                (Ti = document),
                (Ei = Ti.documentElement),
                (br = Ti.body),
                (Il = [Te, Ti, Ei, br]),
                Bt.utils.clamp,
                (Bl = Bt.core.context || function () {}),
                (qi = 'onpointerenter' in br ? 'pointer' : 'mouse'),
                (Nl = St.isTouch =
                    Te.matchMedia && Te.matchMedia('(hover: none), (pointer: coarse)').matches
                        ? 1
                        : 'ontouchstart' in Te || navigator.maxTouchPoints > 0 || navigator.msMaxTouchPoints > 0
                          ? 2
                          : 0),
                (qe = St.eventTypes =
                    (
                        'ontouchstart' in Ei
                            ? 'touchstart,touchmove,touchcancel,touchend'
                            : 'onpointerdown' in Ei
                              ? 'pointerdown,pointermove,pointercancel,pointerup'
                              : 'mousedown,mousemove,mouseup,mouseup'
                    ).split(',')),
                setTimeout(function () {
                    return (Yl = 0);
                }, 500),
                ql(),
                (Is = 1)),
            Is
        );
    };
ne.op = At;
G.cache = 0;
var St = (function () {
    function n(e) {
        this.init(e);
    }
    var t = n.prototype;
    return (
        (t.init = function (i) {
            (Is || Xl(Bt) || console.warn('Please gsap.registerPlugin(Observer)'), Kr || ql());
            var r = i.tolerance,
                s = i.dragMinimum,
                o = i.type,
                a = i.target,
                l = i.lineHeight,
                u = i.debounce,
                h = i.preventDefault,
                f = i.onStop,
                d = i.onStopDelay,
                c = i.ignore,
                _ = i.wheelSpeed,
                p = i.event,
                m = i.onDragStart,
                w = i.onDragEnd,
                b = i.onDrag,
                E = i.onPress,
                v = i.onRelease,
                y = i.onRight,
                T = i.onLeft,
                x = i.onUp,
                C = i.onDown,
                k = i.onChangeX,
                P = i.onChangeY,
                z = i.onChange,
                O = i.onToggleX,
                D = i.onToggleY,
                I = i.onHover,
                W = i.onHoverEnd,
                B = i.onMove,
                R = i.ignoreCheck,
                H = i.isNormalizer,
                X = i.onGestureStart,
                g = i.onGestureEnd,
                K = i.onWheel,
                ot = i.onEnable,
                kt = i.onDisable,
                lt = i.onClick,
                zt = i.scrollSpeed,
                Yt = i.capture,
                bt = i.allowClicks,
                Qt = i.lockAxis,
                qt = i.onLockAxis;
            ((this.target = a = he(a) || Ei),
                (this.vars = i),
                c && (c = Bt.utils.toArray(c)),
                (r = r || 1e-9),
                (s = s || 0),
                (_ = _ || 1),
                (zt = zt || 1),
                (o = o || 'wheel,touch,pointer'),
                (u = u !== !1),
                l || (l = parseFloat(Te.getComputedStyle(br).lineHeight) || 22));
            var di,
                Zt,
                le,
                J,
                mt,
                ue,
                ge,
                S = this,
                me = 0,
                ti = 0,
                pi = i.passive || (!h && i.passive !== !1),
                pt = Di(a, ne),
                ei = Di(a, At),
                _i = pt(),
                Li = ei(),
                Mt = ~o.indexOf('touch') && !~o.indexOf('pointer') && qe[0] === 'pointerdown',
                gi = Zr(a),
                yt = a.ownerDocument || Ti,
                Ne = [0, 0, 0],
                Oe = [0, 0, 0],
                ii = 0,
                Dr = function () {
                    return (ii = Qr());
                },
                xt = function (N, tt) {
                    return (
                        ((S.event = N) && c && Wh(N.target, c)) ||
                        (tt && Mt && N.pointerType !== 'touch') ||
                        (R && R(N, tt))
                    );
                },
                ms = function () {
                    (S._vx.reset(), S._vy.reset(), Zt.pause(), f && f(S));
                },
                ri = function () {
                    var N = (S.deltaX = ra(Ne)),
                        tt = (S.deltaY = ra(Oe)),
                        A = Math.abs(N) >= r,
                        Y = Math.abs(tt) >= r;
                    (z && (A || Y) && z(S, N, tt, Ne, Oe),
                        A &&
                            (y && S.deltaX > 0 && y(S),
                            T && S.deltaX < 0 && T(S),
                            k && k(S),
                            O && S.deltaX < 0 != me < 0 && O(S),
                            (me = S.deltaX),
                            (Ne[0] = Ne[1] = Ne[2] = 0)),
                        Y &&
                            (C && S.deltaY > 0 && C(S),
                            x && S.deltaY < 0 && x(S),
                            P && P(S),
                            D && S.deltaY < 0 != ti < 0 && D(S),
                            (ti = S.deltaY),
                            (Oe[0] = Oe[1] = Oe[2] = 0)),
                        (J || le) && (B && B(S), le && (m && le === 1 && m(S), b && b(S), (le = 0)), (J = !1)),
                        ue && !(ue = !1) && qt && qt(S),
                        mt && (K(S), (mt = !1)),
                        (di = 0));
                },
                or = function (N, tt, A) {
                    ((Ne[A] += N),
                        (Oe[A] += tt),
                        S._vx.update(N),
                        S._vy.update(tt),
                        u ? di || (di = requestAnimationFrame(ri)) : ri());
                },
                ar = function (N, tt) {
                    (Qt && !ge && ((S.axis = ge = Math.abs(N) > Math.abs(tt) ? 'x' : 'y'), (ue = !0)),
                        ge !== 'y' && ((Ne[2] += N), S._vx.update(N, !0)),
                        ge !== 'x' && ((Oe[2] += tt), S._vy.update(tt, !0)),
                        u ? di || (di = requestAnimationFrame(ri)) : ri());
                },
                mi = function (N) {
                    if (!xt(N, 1)) {
                        N = Nr(N, h);
                        var tt = N.clientX,
                            A = N.clientY,
                            Y = tt - S.x,
                            F = A - S.y,
                            q = S.isDragging;
                        ((S.x = tt),
                            (S.y = A),
                            (q || ((Y || F) && (Math.abs(S.startX - tt) >= s || Math.abs(S.startY - A) >= s))) &&
                                ((le = q ? 2 : 1), q || (S.isDragging = !0), ar(Y, F)));
                    }
                },
                Fi = (S.onPress = function (V) {
                    xt(V, 1) ||
                        (V && V.button) ||
                        ((S.axis = ge = null),
                        Zt.pause(),
                        (S.isPressed = !0),
                        (V = Nr(V)),
                        (me = ti = 0),
                        (S.startX = S.x = V.clientX),
                        (S.startY = S.y = V.clientY),
                        S._vx.reset(),
                        S._vy.reset(),
                        te(H ? a : yt, qe[1], mi, pi, !0),
                        (S.deltaX = S.deltaY = 0),
                        E && E(S));
                }),
                j = (S.onRelease = function (V) {
                    if (!xt(V, 1)) {
                        Jt(H ? a : yt, qe[1], mi, !0);
                        var N = !isNaN(S.y - S.startY),
                            tt = S.isDragging,
                            A = tt && (Math.abs(S.x - S.startX) > 3 || Math.abs(S.y - S.startY) > 3),
                            Y = Nr(V);
                        (!A &&
                            N &&
                            (S._vx.reset(),
                            S._vy.reset(),
                            h &&
                                bt &&
                                Bt.delayedCall(0.08, function () {
                                    if (Qr() - ii > 300 && !V.defaultPrevented) {
                                        if (V.target.click) V.target.click();
                                        else if (yt.createEvent) {
                                            var F = yt.createEvent('MouseEvents');
                                            (F.initMouseEvent(
                                                'click',
                                                !0,
                                                !0,
                                                Te,
                                                1,
                                                Y.screenX,
                                                Y.screenY,
                                                Y.clientX,
                                                Y.clientY,
                                                !1,
                                                !1,
                                                !1,
                                                !1,
                                                0,
                                                null,
                                            ),
                                                V.target.dispatchEvent(F));
                                        }
                                    }
                                })),
                            (S.isDragging = S.isGesturing = S.isPressed = !1),
                            f && tt && !H && Zt.restart(!0),
                            le && ri(),
                            w && tt && w(S),
                            v && v(S, A));
                    }
                }),
                zi = function (N) {
                    return N.touches && N.touches.length > 1 && (S.isGesturing = !0) && X(N, S.isDragging);
                },
                Ie = function () {
                    return (S.isGesturing = !1) || g(S);
                },
                Be = function (N) {
                    if (!xt(N)) {
                        var tt = pt(),
                            A = ei();
                        (or((tt - _i) * zt, (A - Li) * zt, 1), (_i = tt), (Li = A), f && Zt.restart(!0));
                    }
                },
                We = function (N) {
                    if (!xt(N)) {
                        ((N = Nr(N, h)), K && (mt = !0));
                        var tt = (N.deltaMode === 1 ? l : N.deltaMode === 2 ? Te.innerHeight : 1) * _;
                        (or(N.deltaX * tt, N.deltaY * tt, 0), f && !H && Zt.restart(!0));
                    }
                },
                Ni = function (N) {
                    if (!xt(N)) {
                        var tt = N.clientX,
                            A = N.clientY,
                            Y = tt - S.x,
                            F = A - S.y;
                        ((S.x = tt), (S.y = A), (J = !0), f && Zt.restart(!0), (Y || F) && ar(Y, F));
                    }
                },
                lr = function (N) {
                    ((S.event = N), I(S));
                },
                si = function (N) {
                    ((S.event = N), W(S));
                },
                Rr = function (N) {
                    return xt(N) || (Nr(N, h) && lt(S));
                };
            ((Zt = S._dc = Bt.delayedCall(d || 0.25, ms).pause()),
                (S.deltaX = S.deltaY = 0),
                (S._vx = Gn(0, 50, !0)),
                (S._vy = Gn(0, 50, !0)),
                (S.scrollX = pt),
                (S.scrollY = ei),
                (S.isDragging = S.isGesturing = S.isPressed = !1),
                Bl(this),
                (S.enable = function (V) {
                    return (
                        S.isEnabled ||
                            (te(gi ? yt : a, 'scroll', Un),
                            o.indexOf('scroll') >= 0 && te(gi ? yt : a, 'scroll', Be, pi, Yt),
                            o.indexOf('wheel') >= 0 && te(a, 'wheel', We, pi, Yt),
                            ((o.indexOf('touch') >= 0 && Nl) || o.indexOf('pointer') >= 0) &&
                                (te(a, qe[0], Fi, pi, Yt),
                                te(yt, qe[2], j),
                                te(yt, qe[3], j),
                                bt && te(a, 'click', Dr, !0, !0),
                                lt && te(a, 'click', Rr),
                                X && te(yt, 'gesturestart', zi),
                                g && te(yt, 'gestureend', Ie),
                                I && te(a, qi + 'enter', lr),
                                W && te(a, qi + 'leave', si),
                                B && te(a, qi + 'move', Ni)),
                            (S.isEnabled = !0),
                            (S.isDragging = S.isGesturing = S.isPressed = J = le = !1),
                            S._vx.reset(),
                            S._vy.reset(),
                            (_i = pt()),
                            (Li = ei()),
                            V && V.type && Fi(V),
                            ot && ot(S)),
                        S
                    );
                }),
                (S.disable = function () {
                    S.isEnabled &&
                        (yr.filter(function (V) {
                            return V !== S && Zr(V.target);
                        }).length || Jt(gi ? yt : a, 'scroll', Un),
                        S.isPressed && (S._vx.reset(), S._vy.reset(), Jt(H ? a : yt, qe[1], mi, !0)),
                        Jt(gi ? yt : a, 'scroll', Be, Yt),
                        Jt(a, 'wheel', We, Yt),
                        Jt(a, qe[0], Fi, Yt),
                        Jt(yt, qe[2], j),
                        Jt(yt, qe[3], j),
                        Jt(a, 'click', Dr, !0),
                        Jt(a, 'click', Rr),
                        Jt(yt, 'gesturestart', zi),
                        Jt(yt, 'gestureend', Ie),
                        Jt(a, qi + 'enter', lr),
                        Jt(a, qi + 'leave', si),
                        Jt(a, qi + 'move', Ni),
                        (S.isEnabled = S.isPressed = S.isDragging = !1),
                        kt && kt(S));
                }),
                (S.kill = S.revert =
                    function () {
                        S.disable();
                        var V = yr.indexOf(S);
                        (V >= 0 && yr.splice(V, 1), li === S && (li = 0));
                    }),
                yr.push(S),
                H && Zr(a) && (li = S),
                S.enable(p));
        }),
        Ih(n, [
            {
                key: 'velocityX',
                get: function () {
                    return this._vx.getVelocity();
                },
            },
            {
                key: 'velocityY',
                get: function () {
                    return this._vy.getVelocity();
                },
            },
        ]),
        n
    );
})();
St.version = '3.13.0';
St.create = function (n) {
    return new St(n);
};
St.register = Xl;
St.getAll = function () {
    return yr.slice();
};
St.getById = function (n) {
    return yr.filter(function (t) {
        return t.vars.id === n;
    })[0];
};
Wl() && Bt.registerPlugin(St);
/*!
 * ScrollTrigger 3.13.0
 * https://gsap.com
 *
 * @license Copyright 2008-2025, GreenSock. All rights reserved.
 * Subject to the terms at https://gsap.com/standard-license
 * @author: Jack Doyle, jack@greensock.com
 */ var M,
    pr,
    U,
    at,
    be,
    et,
    ko,
    rn,
    fs,
    Jr,
    qr,
    xs,
    $t,
    fn,
    jn,
    ie,
    sa,
    na,
    _r,
    Vl,
    bn,
    Hl,
    ee,
    Kn,
    $l,
    Ul,
    wi,
    Qn,
    Po,
    xr,
    Oo,
    sn,
    Zn,
    xn,
    Ts = 1,
    Ut = Date.now,
    Tn = Ut(),
    ze = 0,
    Xr = 0,
    oa = function (t, e, i) {
        var r = we(t) && (t.substr(0, 6) === 'clamp(' || t.indexOf('max') > -1);
        return ((i['_' + e + 'Clamp'] = r), r ? t.substr(6, t.length - 7) : t);
    },
    aa = function (t, e) {
        return e && (!we(t) || t.substr(0, 6) !== 'clamp(') ? 'clamp(' + t + ')' : t;
    },
    Yh = function n() {
        return Xr && requestAnimationFrame(n);
    },
    la = function () {
        return (fn = 1);
    },
    ua = function () {
        return (fn = 0);
    },
    Ue = function (t) {
        return t;
    },
    Vr = function (t) {
        return Math.round(t * 1e5) / 1e5 || 0;
    },
    Gl = function () {
        return typeof window < 'u';
    },
    jl = function () {
        return M || (Gl() && (M = window.gsap) && M.registerPlugin && M);
    },
    er = function (t) {
        return !!~ko.indexOf(t);
    },
    Kl = function (t) {
        return (t === 'Height' ? Oo : U['inner' + t]) || be['client' + t] || et['client' + t];
    },
    Ql = function (t) {
        return (
            Oi(t, 'getBoundingClientRect') ||
            (er(t)
                ? function () {
                      return ((Xs.width = U.innerWidth), (Xs.height = Oo), Xs);
                  }
                : function () {
                      return ai(t);
                  })
        );
    },
    qh = function (t, e, i) {
        var r = i.d,
            s = i.d2,
            o = i.a;
        return (o = Oi(t, 'getBoundingClientRect'))
            ? function () {
                  return o()[r];
              }
            : function () {
                  return (e ? Kl(s) : t['client' + s]) || 0;
              };
    },
    Xh = function (t, e) {
        return !e || ~Ze.indexOf(t)
            ? Ql(t)
            : function () {
                  return Xs;
              };
    },
    Ke = function (t, e) {
        var i = e.s,
            r = e.d2,
            s = e.d,
            o = e.a;
        return Math.max(
            0,
            (i = 'scroll' + r) && (o = Oi(t, i))
                ? o() - Ql(t)()[s]
                : er(t)
                  ? (be[i] || et[i]) - Kl(r)
                  : t[i] - t['offset' + r],
        );
    },
    Es = function (t, e) {
        for (var i = 0; i < _r.length; i += 3) (!e || ~e.indexOf(_r[i + 1])) && t(_r[i], _r[i + 1], _r[i + 2]);
    },
    we = function (t) {
        return typeof t == 'string';
    },
    jt = function (t) {
        return typeof t == 'function';
    },
    Hr = function (t) {
        return typeof t == 'number';
    },
    Xi = function (t) {
        return typeof t == 'object';
    },
    Ir = function (t, e, i) {
        return t && t.progress(e ? 0 : 1) && i && t.pause();
    },
    En = function (t, e) {
        if (t.enabled) {
            var i = t._ctx
                ? t._ctx.add(function () {
                      return e(t);
                  })
                : e(t);
            i && i.totalTime && (t.callbackAnimation = i);
        }
    },
    hr = Math.abs,
    Zl = 'left',
    Jl = 'top',
    Ao = 'right',
    Mo = 'bottom',
    Qi = 'width',
    Zi = 'height',
    ts = 'Right',
    es = 'Left',
    is = 'Top',
    rs = 'Bottom',
    Tt = 'padding',
    Me = 'margin',
    Mr = 'Width',
    Do = 'Height',
    Ot = 'px',
    De = function (t) {
        return U.getComputedStyle(t);
    },
    Vh = function (t) {
        var e = De(t).position;
        t.style.position = e === 'absolute' || e === 'fixed' ? e : 'relative';
    },
    ha = function (t, e) {
        for (var i in e) i in t || (t[i] = e[i]);
        return t;
    },
    ai = function (t, e) {
        var i =
                e &&
                De(t)[jn] !== 'matrix(1, 0, 0, 1, 0, 0)' &&
                M.to(t, {
                    x: 0,
                    y: 0,
                    xPercent: 0,
                    yPercent: 0,
                    rotation: 0,
                    rotationX: 0,
                    rotationY: 0,
                    scale: 1,
                    skewX: 0,
                    skewY: 0,
                }).progress(1),
            r = t.getBoundingClientRect();
        return (i && i.progress(0).kill(), r);
    },
    nn = function (t, e) {
        var i = e.d2;
        return t['offset' + i] || t['client' + i] || 0;
    },
    tu = function (t) {
        var e = [],
            i = t.labels,
            r = t.duration(),
            s;
        for (s in i) e.push(i[s] / r);
        return e;
    },
    Hh = function (t) {
        return function (e) {
            return M.utils.snap(tu(t), e);
        };
    },
    Ro = function (t) {
        var e = M.utils.snap(t),
            i =
                Array.isArray(t) &&
                t.slice(0).sort(function (r, s) {
                    return r - s;
                });
        return i
            ? function (r, s, o) {
                  o === void 0 && (o = 0.001);
                  var a;
                  if (!s) return e(r);
                  if (s > 0) {
                      for (r -= o, a = 0; a < i.length; a++) if (i[a] >= r) return i[a];
                      return i[a - 1];
                  } else for (a = i.length, r += o; a--; ) if (i[a] <= r) return i[a];
                  return i[0];
              }
            : function (r, s, o) {
                  o === void 0 && (o = 0.001);
                  var a = e(r);
                  return !s || Math.abs(a - r) < o || a - r < 0 == s < 0 ? a : e(s < 0 ? r - t : r + t);
              };
    },
    $h = function (t) {
        return function (e, i) {
            return Ro(tu(t))(e, i.direction);
        };
    },
    Cs = function (t, e, i, r) {
        return i.split(',').forEach(function (s) {
            return t(e, s, r);
        });
    },
    Lt = function (t, e, i, r, s) {
        return t.addEventListener(e, i, {passive: !r, capture: !!s});
    },
    Rt = function (t, e, i, r) {
        return t.removeEventListener(e, i, !!r);
    },
    ks = function (t, e, i) {
        ((i = i && i.wheelHandler), i && (t(e, 'wheel', i), t(e, 'touchmove', i)));
    },
    ca = {startColor: 'green', endColor: 'red', indent: 0, fontSize: '16px', fontWeight: 'normal'},
    Ps = {toggleActions: 'play', anticipatePin: 0},
    on = {top: 0, left: 0, center: 0.5, bottom: 1, right: 1},
    Bs = function (t, e) {
        if (we(t)) {
            var i = t.indexOf('='),
                r = ~i ? +(t.charAt(i - 1) + 1) * parseFloat(t.substr(i + 1)) : 0;
            (~i && (t.indexOf('%') > i && (r *= e / 100), (t = t.substr(0, i - 1))),
                (t = r + (t in on ? on[t] * e : ~t.indexOf('%') ? (parseFloat(t) * e) / 100 : parseFloat(t) || 0)));
        }
        return t;
    },
    Os = function (t, e, i, r, s, o, a, l) {
        var u = s.startColor,
            h = s.endColor,
            f = s.fontSize,
            d = s.indent,
            c = s.fontWeight,
            _ = at.createElement('div'),
            p = er(i) || Oi(i, 'pinType') === 'fixed',
            m = t.indexOf('scroller') !== -1,
            w = p ? et : i,
            b = t.indexOf('start') !== -1,
            E = b ? u : h,
            v =
                'border-color:' +
                E +
                ';font-size:' +
                f +
                ';color:' +
                E +
                ';font-weight:' +
                c +
                ';pointer-events:none;white-space:nowrap;font-family:sans-serif,Arial;z-index:1000;padding:4px 8px;border-width:0;border-style:solid;';
        return (
            (v += 'position:' + ((m || l) && p ? 'fixed;' : 'absolute;')),
            (m || l || !p) && (v += (r === At ? Ao : Mo) + ':' + (o + parseFloat(d)) + 'px;'),
            a && (v += 'box-sizing:border-box;text-align:left;width:' + a.offsetWidth + 'px;'),
            (_._isStart = b),
            _.setAttribute('class', 'gsap-marker-' + t + (e ? ' marker-' + e : '')),
            (_.style.cssText = v),
            (_.innerText = e || e === 0 ? t + '-' + e : t),
            w.children[0] ? w.insertBefore(_, w.children[0]) : w.appendChild(_),
            (_._offset = _['offset' + r.op.d2]),
            Ws(_, 0, r, b),
            _
        );
    },
    Ws = function (t, e, i, r) {
        var s = {display: 'block'},
            o = i[r ? 'os2' : 'p2'],
            a = i[r ? 'p2' : 'os2'];
        ((t._isFlipped = r),
            (s[i.a + 'Percent'] = r ? -100 : 0),
            (s[i.a] = r ? '1px' : 0),
            (s['border' + o + Mr] = 1),
            (s['border' + a + Mr] = 0),
            (s[i.p] = e + 'px'),
            M.set(t, s));
    },
    $ = [],
    Jn = {},
    ds,
    fa = function () {
        return Ut() - ze > 34 && (ds || (ds = requestAnimationFrame(hi)));
    },
    cr = function () {
        (!ee || !ee.isPressed || ee.startX > et.clientWidth) &&
            (G.cache++, ee ? ds || (ds = requestAnimationFrame(hi)) : hi(), ze || rr('scrollStart'), (ze = Ut()));
    },
    Cn = function () {
        ((Ul = U.innerWidth), ($l = U.innerHeight));
    },
    $r = function (t) {
        (G.cache++,
            (t === !0 ||
                (!$t &&
                    !Hl &&
                    !at.fullscreenElement &&
                    !at.webkitFullscreenElement &&
                    (!Kn || Ul !== U.innerWidth || Math.abs(U.innerHeight - $l) > U.innerHeight * 0.25))) &&
                rn.restart(!0));
    },
    ir = {},
    Uh = [],
    eu = function n() {
        return Rt(L, 'scrollEnd', n) || $i(!0);
    },
    rr = function (t) {
        return (
            (ir[t] &&
                ir[t].map(function (e) {
                    return e();
                })) ||
            Uh
        );
    },
    ve = [],
    iu = function (t) {
        for (var e = 0; e < ve.length; e += 5)
            (!t || (ve[e + 4] && ve[e + 4].query === t)) &&
                ((ve[e].style.cssText = ve[e + 1]),
                ve[e].getBBox && ve[e].setAttribute('transform', ve[e + 2] || ''),
                (ve[e + 3].uncache = 1));
    },
    Lo = function (t, e) {
        var i;
        for (ie = 0; ie < $.length; ie++)
            ((i = $[ie]), i && (!e || i._ctx === e) && (t ? i.kill(1) : i.revert(!0, !0)));
        ((sn = !0), e && iu(e), e || rr('revert'));
    },
    ru = function (t, e) {
        (G.cache++,
            (e || !re) &&
                G.forEach(function (i) {
                    return jt(i) && i.cacheID++ && (i.rec = 0);
                }),
            we(t) && (U.history.scrollRestoration = Po = t));
    },
    re,
    Ji = 0,
    da,
    Gh = function () {
        if (da !== Ji) {
            var t = (da = Ji);
            requestAnimationFrame(function () {
                return t === Ji && $i(!0);
            });
        }
    },
    su = function () {
        (et.appendChild(xr), (Oo = (!ee && xr.offsetHeight) || U.innerHeight), et.removeChild(xr));
    },
    pa = function (t) {
        return fs(
            '.gsap-marker-start, .gsap-marker-end, .gsap-marker-scroller-start, .gsap-marker-scroller-end',
        ).forEach(function (e) {
            return (e.style.display = t ? 'none' : 'block');
        });
    },
    $i = function (t, e) {
        if (((be = at.documentElement), (et = at.body), (ko = [U, at, be, et]), ze && !t && !sn)) {
            Lt(L, 'scrollEnd', eu);
            return;
        }
        (su(),
            (re = L.isRefreshing = !0),
            G.forEach(function (r) {
                return jt(r) && ++r.cacheID && (r.rec = r());
            }));
        var i = rr('refreshInit');
        (Vl && L.sort(),
            e || Lo(),
            G.forEach(function (r) {
                jt(r) && (r.smooth && (r.target.style.scrollBehavior = 'auto'), r(0));
            }),
            $.slice(0).forEach(function (r) {
                return r.refresh();
            }),
            (sn = !1),
            $.forEach(function (r) {
                if (r._subPinOffset && r.pin) {
                    var s = r.vars.horizontal ? 'offsetWidth' : 'offsetHeight',
                        o = r.pin[s];
                    (r.revert(!0, 1), r.adjustPinSpacing(r.pin[s] - o), r.refresh());
                }
            }),
            (Zn = 1),
            pa(!0),
            $.forEach(function (r) {
                var s = Ke(r.scroller, r._dir),
                    o = r.vars.end === 'max' || (r._endClamp && r.end > s),
                    a = r._startClamp && r.start >= s;
                (o || a) && r.setPositions(a ? s - 1 : r.start, o ? Math.max(a ? s : r.start + 1, s) : r.end, !0);
            }),
            pa(!1),
            (Zn = 0),
            i.forEach(function (r) {
                return r && r.render && r.render(-1);
            }),
            G.forEach(function (r) {
                jt(r) &&
                    (r.smooth &&
                        requestAnimationFrame(function () {
                            return (r.target.style.scrollBehavior = 'smooth');
                        }),
                    r.rec && r(r.rec));
            }),
            ru(Po, 1),
            rn.pause(),
            Ji++,
            (re = 2),
            hi(2),
            $.forEach(function (r) {
                return jt(r.vars.onRefresh) && r.vars.onRefresh(r);
            }),
            (re = L.isRefreshing = !1),
            rr('refresh'));
    },
    to = 0,
    Ys = 1,
    ss,
    hi = function (t) {
        if (t === 2 || (!re && !sn)) {
            ((L.isUpdating = !0), ss && ss.update(0));
            var e = $.length,
                i = Ut(),
                r = i - Tn >= 50,
                s = e && $[0].scroll();
            if (
                ((Ys = to > s ? -1 : 1),
                re || (to = s),
                r && (ze && !fn && i - ze > 200 && ((ze = 0), rr('scrollEnd')), (qr = Tn), (Tn = i)),
                Ys < 0)
            ) {
                for (ie = e; ie-- > 0; ) $[ie] && $[ie].update(0, r);
                Ys = 1;
            } else for (ie = 0; ie < e; ie++) $[ie] && $[ie].update(0, r);
            L.isUpdating = !1;
        }
        ds = 0;
    },
    eo = [
        Zl,
        Jl,
        Mo,
        Ao,
        Me + rs,
        Me + ts,
        Me + is,
        Me + es,
        'display',
        'flexShrink',
        'float',
        'zIndex',
        'gridColumnStart',
        'gridColumnEnd',
        'gridRowStart',
        'gridRowEnd',
        'gridArea',
        'justifySelf',
        'alignSelf',
        'placeSelf',
        'order',
    ],
    qs = eo.concat([
        Qi,
        Zi,
        'boxSizing',
        'max' + Mr,
        'max' + Do,
        'position',
        Me,
        Tt,
        Tt + is,
        Tt + ts,
        Tt + rs,
        Tt + es,
    ]),
    jh = function (t, e, i) {
        Tr(i);
        var r = t._gsap;
        if (r.spacerIsNative) Tr(r.spacerState);
        else if (t._gsap.swappedIn) {
            var s = e.parentNode;
            s && (s.insertBefore(t, e), s.removeChild(e));
        }
        t._gsap.swappedIn = !1;
    },
    kn = function (t, e, i, r) {
        if (!t._gsap.swappedIn) {
            for (var s = eo.length, o = e.style, a = t.style, l; s--; ) ((l = eo[s]), (o[l] = i[l]));
            ((o.position = i.position === 'absolute' ? 'absolute' : 'relative'),
                i.display === 'inline' && (o.display = 'inline-block'),
                (a[Mo] = a[Ao] = 'auto'),
                (o.flexBasis = i.flexBasis || 'auto'),
                (o.overflow = 'visible'),
                (o.boxSizing = 'border-box'),
                (o[Qi] = nn(t, ne) + Ot),
                (o[Zi] = nn(t, At) + Ot),
                (o[Tt] = a[Me] = a[Jl] = a[Zl] = '0'),
                Tr(r),
                (a[Qi] = a['max' + Mr] = i[Qi]),
                (a[Zi] = a['max' + Do] = i[Zi]),
                (a[Tt] = i[Tt]),
                t.parentNode !== e && (t.parentNode.insertBefore(e, t), e.appendChild(t)),
                (t._gsap.swappedIn = !0));
        }
    },
    Kh = /([A-Z])/g,
    Tr = function (t) {
        if (t) {
            var e = t.t.style,
                i = t.length,
                r = 0,
                s,
                o;
            for ((t.t._gsap || M.core.getCache(t.t)).uncache = 1; r < i; r += 2)
                ((o = t[r + 1]),
                    (s = t[r]),
                    o ? (e[s] = o) : e[s] && e.removeProperty(s.replace(Kh, '-$1').toLowerCase()));
        }
    },
    As = function (t) {
        for (var e = qs.length, i = t.style, r = [], s = 0; s < e; s++) r.push(qs[s], i[qs[s]]);
        return ((r.t = t), r);
    },
    Qh = function (t, e, i) {
        for (var r = [], s = t.length, o = i ? 8 : 0, a; o < s; o += 2)
            ((a = t[o]), r.push(a, a in e ? e[a] : t[o + 1]));
        return ((r.t = t.t), r);
    },
    Xs = {left: 0, top: 0},
    _a = function (t, e, i, r, s, o, a, l, u, h, f, d, c, _) {
        (jt(t) && (t = t(l)),
            we(t) && t.substr(0, 3) === 'max' && (t = d + (t.charAt(4) === '=' ? Bs('0' + t.substr(3), i) : 0)));
        var p = c ? c.time() : 0,
            m,
            w,
            b;
        if ((c && c.seek(0), isNaN(t) || (t = +t), Hr(t)))
            (c && (t = M.utils.mapRange(c.scrollTrigger.start, c.scrollTrigger.end, 0, d, t)), a && Ws(a, i, r, !0));
        else {
            jt(e) && (e = e(l));
            var E = (t || '0').split(' '),
                v,
                y,
                T,
                x;
            ((b = he(e, l) || et),
                (v = ai(b) || {}),
                (!v || (!v.left && !v.top)) &&
                    De(b).display === 'none' &&
                    ((x = b.style.display),
                    (b.style.display = 'block'),
                    (v = ai(b)),
                    x ? (b.style.display = x) : b.style.removeProperty('display')),
                (y = Bs(E[0], v[r.d])),
                (T = Bs(E[1] || '0', i)),
                (t = v[r.p] - u[r.p] - h + y + s - T),
                a && Ws(a, T, r, i - T < 20 || (a._isStart && T > 20)),
                (i -= i - T));
        }
        if ((_ && ((l[_] = t || -0.001), t < 0 && (t = 0)), o)) {
            var C = t + i,
                k = o._isStart;
            ((m = 'scroll' + r.d2),
                Ws(o, C, r, (k && C > 20) || (!k && (f ? Math.max(et[m], be[m]) : o.parentNode[m]) <= C + 1)),
                f && ((u = ai(a)), f && (o.style[r.op.p] = u[r.op.p] - r.op.m - o._offset + Ot)));
        }
        return (
            c &&
                b &&
                ((m = ai(b)),
                c.seek(d),
                (w = ai(b)),
                (c._caScrollDist = m[r.p] - w[r.p]),
                (t = (t / c._caScrollDist) * d)),
            c && c.seek(p),
            c ? t : Math.round(t)
        );
    },
    Zh = /(webkit|moz|length|cssText|inset)/i,
    ga = function (t, e, i, r) {
        if (t.parentNode !== e) {
            var s = t.style,
                o,
                a;
            if (e === et) {
                ((t._stOrig = s.cssText), (a = De(t)));
                for (o in a) !+o && !Zh.test(o) && a[o] && typeof s[o] == 'string' && o !== '0' && (s[o] = a[o]);
                ((s.top = i), (s.left = r));
            } else s.cssText = t._stOrig;
            ((M.core.getCache(t).uncache = 1), e.appendChild(t));
        }
    },
    nu = function (t, e, i) {
        var r = e,
            s = r;
        return function (o) {
            var a = Math.round(t());
            return (
                a !== r && a !== s && Math.abs(a - r) > 3 && Math.abs(a - s) > 3 && ((o = a), i && i()),
                (s = r),
                (r = Math.round(o)),
                r
            );
        };
    },
    Ms = function (t, e, i) {
        var r = {};
        ((r[e.p] = '+=' + i), M.set(t, r));
    },
    ma = function (t, e) {
        var i = Di(t, e),
            r = '_scroll' + e.p2,
            s = function o(a, l, u, h, f) {
                var d = o.tween,
                    c = l.onComplete,
                    _ = {};
                u = u || i();
                var p = nu(i, u, function () {
                    (d.kill(), (o.tween = 0));
                });
                return (
                    (f = (h && f) || 0),
                    (h = h || a - u),
                    d && d.kill(),
                    (l[r] = a),
                    (l.inherit = !1),
                    (l.modifiers = _),
                    (_[r] = function () {
                        return p(u + h * d.ratio + f * d.ratio * d.ratio);
                    }),
                    (l.onUpdate = function () {
                        (G.cache++, o.tween && hi());
                    }),
                    (l.onComplete = function () {
                        ((o.tween = 0), c && c.call(d));
                    }),
                    (d = o.tween = M.to(t, l)),
                    d
                );
            };
        return (
            (t[r] = i),
            (i.wheelHandler = function () {
                return s.tween && s.tween.kill() && (s.tween = 0);
            }),
            Lt(t, 'wheel', i.wheelHandler),
            L.isTouch && Lt(t, 'touchmove', i.wheelHandler),
            s
        );
    },
    L = (function () {
        function n(e, i) {
            (pr || n.register(M) || console.warn('Please gsap.registerPlugin(ScrollTrigger)'),
                Qn(this),
                this.init(e, i));
        }
        var t = n.prototype;
        return (
            (t.init = function (i, r) {
                if (((this.progress = this.start = 0), this.vars && this.kill(!0, !0), !Xr)) {
                    this.update = this.refresh = this.kill = Ue;
                    return;
                }
                i = ha(we(i) || Hr(i) || i.nodeType ? {trigger: i} : i, Ps);
                var s = i,
                    o = s.onUpdate,
                    a = s.toggleClass,
                    l = s.id,
                    u = s.onToggle,
                    h = s.onRefresh,
                    f = s.scrub,
                    d = s.trigger,
                    c = s.pin,
                    _ = s.pinSpacing,
                    p = s.invalidateOnRefresh,
                    m = s.anticipatePin,
                    w = s.onScrubComplete,
                    b = s.onSnapComplete,
                    E = s.once,
                    v = s.snap,
                    y = s.pinReparent,
                    T = s.pinSpacer,
                    x = s.containerAnimation,
                    C = s.fastScrollEnd,
                    k = s.preventOverlaps,
                    P = i.horizontal || (i.containerAnimation && i.horizontal !== !1) ? ne : At,
                    z = !f && f !== 0,
                    O = he(i.scroller || U),
                    D = M.core.getCache(O),
                    I = er(O),
                    W = ('pinType' in i ? i.pinType : Oi(O, 'pinType') || (I && 'fixed')) === 'fixed',
                    B = [i.onEnter, i.onLeave, i.onEnterBack, i.onLeaveBack],
                    R = z && i.toggleActions.split(' '),
                    H = 'markers' in i ? i.markers : Ps.markers,
                    X = I ? 0 : parseFloat(De(O)['border' + P.p2 + Mr]) || 0,
                    g = this,
                    K =
                        i.onRefreshInit &&
                        function () {
                            return i.onRefreshInit(g);
                        },
                    ot = qh(O, I, P),
                    kt = Xh(O, I),
                    lt = 0,
                    zt = 0,
                    Yt = 0,
                    bt = Di(O, P),
                    Qt,
                    qt,
                    di,
                    Zt,
                    le,
                    J,
                    mt,
                    ue,
                    ge,
                    S,
                    me,
                    ti,
                    pi,
                    pt,
                    ei,
                    _i,
                    Li,
                    Mt,
                    gi,
                    yt,
                    Ne,
                    Oe,
                    ii,
                    Dr,
                    xt,
                    ms,
                    ri,
                    or,
                    ar,
                    mi,
                    Fi,
                    j,
                    zi,
                    Ie,
                    Be,
                    We,
                    Ni,
                    lr,
                    si;
                if (
                    ((g._startClamp = g._endClamp = !1),
                    (g._dir = P),
                    (m *= 45),
                    (g.scroller = O),
                    (g.scroll = x ? x.time.bind(x) : bt),
                    (Zt = bt()),
                    (g.vars = i),
                    (r = r || i.animation),
                    'refreshPriority' in i && ((Vl = 1), i.refreshPriority === -9999 && (ss = g)),
                    (D.tweenScroll = D.tweenScroll || {top: ma(O, At), left: ma(O, ne)}),
                    (g.tweenTo = Qt = D.tweenScroll[P.p]),
                    (g.scrubDuration = function (A) {
                        ((zi = Hr(A) && A),
                            zi
                                ? j
                                    ? j.duration(A)
                                    : (j = M.to(r, {
                                          ease: 'expo',
                                          totalProgress: '+=0',
                                          inherit: !1,
                                          duration: zi,
                                          paused: !0,
                                          onComplete: function () {
                                              return w && w(g);
                                          },
                                      }))
                                : (j && j.progress(1).kill(), (j = 0)));
                    }),
                    r &&
                        ((r.vars.lazy = !1),
                        (r._initted && !g.isReverted) ||
                            (r.vars.immediateRender !== !1 &&
                                i.immediateRender !== !1 &&
                                r.duration() &&
                                r.render(0, !0, !0)),
                        (g.animation = r.pause()),
                        (r.scrollTrigger = g),
                        g.scrubDuration(f),
                        (mi = 0),
                        l || (l = r.vars.id)),
                    v &&
                        ((!Xi(v) || v.push) && (v = {snapTo: v}),
                        'scrollBehavior' in et.style && M.set(I ? [et, be] : O, {scrollBehavior: 'auto'}),
                        G.forEach(function (A) {
                            return jt(A) && A.target === (I ? at.scrollingElement || be : O) && (A.smooth = !1);
                        }),
                        (di = jt(v.snapTo)
                            ? v.snapTo
                            : v.snapTo === 'labels'
                              ? Hh(r)
                              : v.snapTo === 'labelsDirectional'
                                ? $h(r)
                                : v.directional !== !1
                                  ? function (A, Y) {
                                        return Ro(v.snapTo)(A, Ut() - zt < 500 ? 0 : Y.direction);
                                    }
                                  : M.utils.snap(v.snapTo)),
                        (Ie = v.duration || {min: 0.1, max: 2}),
                        (Ie = Xi(Ie) ? Jr(Ie.min, Ie.max) : Jr(Ie, Ie)),
                        (Be = M.delayedCall(v.delay || zi / 2 || 0.1, function () {
                            var A = bt(),
                                Y = Ut() - zt < 500,
                                F = Qt.tween;
                            if ((Y || Math.abs(g.getVelocity()) < 10) && !F && !fn && lt !== A) {
                                var q = (A - J) / pt,
                                    Dt = r && !z ? r.totalProgress() : q,
                                    Q = Y ? 0 : ((Dt - Fi) / (Ut() - qr)) * 1e3 || 0,
                                    vt = M.utils.clamp(-q, 1 - q, (hr(Q / 2) * Q) / 0.185),
                                    Xt = q + (v.inertia === !1 ? 0 : vt),
                                    _t,
                                    ut,
                                    rt = v,
                                    Ye = rt.onStart,
                                    ct = rt.onInterrupt,
                                    ye = rt.onComplete;
                                if (
                                    ((_t = di(Xt, g)),
                                    Hr(_t) || (_t = Xt),
                                    (ut = Math.max(0, Math.round(J + _t * pt))),
                                    A <= mt && A >= J && ut !== A)
                                ) {
                                    if (F && !F._initted && F.data <= hr(ut - A)) return;
                                    (v.inertia === !1 && (vt = _t - q),
                                        Qt(
                                            ut,
                                            {
                                                duration: Ie(
                                                    hr((Math.max(hr(Xt - Dt), hr(_t - Dt)) * 0.185) / Q / 0.05 || 0),
                                                ),
                                                ease: v.ease || 'power3',
                                                data: hr(ut - A),
                                                onInterrupt: function () {
                                                    return Be.restart(!0) && ct && ct(g);
                                                },
                                                onComplete: function () {
                                                    (g.update(),
                                                        (lt = bt()),
                                                        r &&
                                                            !z &&
                                                            (j
                                                                ? j.resetTo('totalProgress', _t, r._tTime / r._tDur)
                                                                : r.progress(_t)),
                                                        (mi = Fi = r && !z ? r.totalProgress() : g.progress),
                                                        b && b(g),
                                                        ye && ye(g));
                                                },
                                            },
                                            A,
                                            vt * pt,
                                            ut - A - vt * pt,
                                        ),
                                        Ye && Ye(g, Qt.tween));
                                }
                            } else g.isActive && lt !== A && Be.restart(!0);
                        }).pause())),
                    l && (Jn[l] = g),
                    (d = g.trigger = he(d || (c !== !0 && c))),
                    (si = d && d._gsap && d._gsap.stRevert),
                    si && (si = si(g)),
                    (c = c === !0 ? d : he(c)),
                    we(a) && (a = {targets: d, className: a}),
                    c &&
                        (_ === !1 ||
                            _ === Me ||
                            (_ =
                                !_ && c.parentNode && c.parentNode.style && De(c.parentNode).display === 'flex'
                                    ? !1
                                    : Tt),
                        (g.pin = c),
                        (qt = M.core.getCache(c)),
                        qt.spacer
                            ? (ei = qt.pinState)
                            : (T &&
                                  ((T = he(T)),
                                  T && !T.nodeType && (T = T.current || T.nativeElement),
                                  (qt.spacerIsNative = !!T),
                                  T && (qt.spacerState = As(T))),
                              (qt.spacer = Mt = T || at.createElement('div')),
                              Mt.classList.add('pin-spacer'),
                              l && Mt.classList.add('pin-spacer-' + l),
                              (qt.pinState = ei = As(c))),
                        i.force3D !== !1 && M.set(c, {force3D: !0}),
                        (g.spacer = Mt = qt.spacer),
                        (ar = De(c)),
                        (Dr = ar[_ + P.os2]),
                        (yt = M.getProperty(c)),
                        (Ne = M.quickSetter(c, P.a, Ot)),
                        kn(c, Mt, ar),
                        (Li = As(c))),
                    H)
                ) {
                    ((ti = Xi(H) ? ha(H, ca) : ca),
                        (S = Os('scroller-start', l, O, P, ti, 0)),
                        (me = Os('scroller-end', l, O, P, ti, 0, S)),
                        (gi = S['offset' + P.op.d2]));
                    var Rr = he(Oi(O, 'content') || O);
                    ((ue = this.markerStart = Os('start', l, Rr, P, ti, gi, 0, x)),
                        (ge = this.markerEnd = Os('end', l, Rr, P, ti, gi, 0, x)),
                        x && (lr = M.quickSetter([ue, ge], P.a, Ot)),
                        !W &&
                            !(Ze.length && Oi(O, 'fixedMarkers') === !0) &&
                            (Vh(I ? et : O),
                            M.set([S, me], {force3D: !0}),
                            (ms = M.quickSetter(S, P.a, Ot)),
                            (or = M.quickSetter(me, P.a, Ot))));
                }
                if (x) {
                    var V = x.vars.onUpdate,
                        N = x.vars.onUpdateParams;
                    x.eventCallback('onUpdate', function () {
                        (g.update(0, 0, 1), V && V.apply(x, N || []));
                    });
                }
                if (
                    ((g.previous = function () {
                        return $[$.indexOf(g) - 1];
                    }),
                    (g.next = function () {
                        return $[$.indexOf(g) + 1];
                    }),
                    (g.revert = function (A, Y) {
                        if (!Y) return g.kill(!0);
                        var F = A !== !1 || !g.enabled,
                            q = $t;
                        F !== g.isReverted &&
                            (F &&
                                ((We = Math.max(bt(), g.scroll.rec || 0)), (Yt = g.progress), (Ni = r && r.progress())),
                            ue &&
                                [ue, ge, S, me].forEach(function (Dt) {
                                    return (Dt.style.display = F ? 'none' : 'block');
                                }),
                            F && (($t = g), g.update(F)),
                            c && (!y || !g.isActive) && (F ? jh(c, Mt, ei) : kn(c, Mt, De(c), xt)),
                            F || g.update(F),
                            ($t = q),
                            (g.isReverted = F));
                    }),
                    (g.refresh = function (A, Y, F, q) {
                        if (!(($t || !g.enabled) && !Y)) {
                            if (c && A && ze) {
                                Lt(n, 'scrollEnd', eu);
                                return;
                            }
                            (!re && K && K(g),
                                ($t = g),
                                Qt.tween && !F && (Qt.tween.kill(), (Qt.tween = 0)),
                                j && j.pause(),
                                p &&
                                    r &&
                                    (r.revert({kill: !1}).invalidate(),
                                    r.getChildren &&
                                        r.getChildren(!0, !0, !1).forEach(function (yi) {
                                            return yi.vars.immediateRender && yi.render(0, !0, !0);
                                        })),
                                g.isReverted || g.revert(!0, !0),
                                (g._subPinOffset = !1));
                            var Dt = ot(),
                                Q = kt(),
                                vt = x ? x.duration() : Ke(O, P),
                                Xt = pt <= 0.01 || !pt,
                                _t = 0,
                                ut = q || 0,
                                rt = Xi(F) ? F.end : i.end,
                                Ye = i.endTrigger || d,
                                ct = Xi(F) ? F.start : i.start || (i.start === 0 || !d ? 0 : c ? '0 0' : '0 100%'),
                                ye = (g.pinnedContainer = i.pinnedContainer && he(i.pinnedContainer, g)),
                                Xe = (d && Math.max(0, $.indexOf(g))) || 0,
                                Nt = Xe,
                                It,
                                Vt,
                                Ii,
                                ys,
                                Ht,
                                Pt,
                                Ve,
                                dn,
                                Bo,
                                Lr,
                                He,
                                Fr,
                                vs;
                            for (
                                H && Xi(F) && ((Fr = M.getProperty(S, P.p)), (vs = M.getProperty(me, P.p)));
                                Nt-- > 0;

                            )
                                ((Pt = $[Nt]),
                                    Pt.end || Pt.refresh(0, 1) || ($t = g),
                                    (Ve = Pt.pin),
                                    Ve &&
                                        (Ve === d || Ve === c || Ve === ye) &&
                                        !Pt.isReverted &&
                                        (Lr || (Lr = []), Lr.unshift(Pt), Pt.revert(!0, !0)),
                                    Pt !== $[Nt] && (Xe--, Nt--));
                            for (
                                jt(ct) && (ct = ct(g)),
                                    ct = oa(ct, 'start', g),
                                    J =
                                        _a(
                                            ct,
                                            d,
                                            Dt,
                                            P,
                                            bt(),
                                            ue,
                                            S,
                                            g,
                                            Q,
                                            X,
                                            W,
                                            vt,
                                            x,
                                            g._startClamp && '_startClamp',
                                        ) || (c ? -0.001 : 0),
                                    jt(rt) && (rt = rt(g)),
                                    we(rt) &&
                                        !rt.indexOf('+=') &&
                                        (~rt.indexOf(' ')
                                            ? (rt = (we(ct) ? ct.split(' ')[0] : '') + rt)
                                            : ((_t = Bs(rt.substr(2), Dt)),
                                              (rt = we(ct)
                                                  ? ct
                                                  : (x
                                                        ? M.utils.mapRange(
                                                              0,
                                                              x.duration(),
                                                              x.scrollTrigger.start,
                                                              x.scrollTrigger.end,
                                                              J,
                                                          )
                                                        : J) + _t),
                                              (Ye = d))),
                                    rt = oa(rt, 'end', g),
                                    mt =
                                        Math.max(
                                            J,
                                            _a(
                                                rt || (Ye ? '100% 0' : vt),
                                                Ye,
                                                Dt,
                                                P,
                                                bt() + _t,
                                                ge,
                                                me,
                                                g,
                                                Q,
                                                X,
                                                W,
                                                vt,
                                                x,
                                                g._endClamp && '_endClamp',
                                            ),
                                        ) || -0.001,
                                    _t = 0,
                                    Nt = Xe;
                                Nt--;

                            )
                                ((Pt = $[Nt]),
                                    (Ve = Pt.pin),
                                    Ve &&
                                        Pt.start - Pt._pinPush <= J &&
                                        !x &&
                                        Pt.end > 0 &&
                                        ((It = Pt.end - (g._startClamp ? Math.max(0, Pt.start) : Pt.start)),
                                        ((Ve === d && Pt.start - Pt._pinPush < J) || Ve === ye) &&
                                            isNaN(ct) &&
                                            (_t += It * (1 - Pt.progress)),
                                        Ve === c && (ut += It)));
                            if (
                                ((J += _t),
                                (mt += _t),
                                g._startClamp && (g._startClamp += _t),
                                g._endClamp && !re && ((g._endClamp = mt || -0.001), (mt = Math.min(mt, Ke(O, P)))),
                                (pt = mt - J || ((J -= 0.01) && 0.001)),
                                Xt && (Yt = M.utils.clamp(0, 1, M.utils.normalize(J, mt, We))),
                                (g._pinPush = ut),
                                ue &&
                                    _t &&
                                    ((It = {}),
                                    (It[P.a] = '+=' + _t),
                                    ye && (It[P.p] = '-=' + bt()),
                                    M.set([ue, ge], It)),
                                c && !(Zn && g.end >= Ke(O, P)))
                            )
                                ((It = De(c)),
                                    (ys = P === At),
                                    (Ii = bt()),
                                    (Oe = parseFloat(yt(P.a)) + ut),
                                    !vt &&
                                        mt > 1 &&
                                        ((He = (I ? at.scrollingElement || be : O).style),
                                        (He = {style: He, value: He['overflow' + P.a.toUpperCase()]}),
                                        I &&
                                            De(et)['overflow' + P.a.toUpperCase()] !== 'scroll' &&
                                            (He.style['overflow' + P.a.toUpperCase()] = 'scroll')),
                                    kn(c, Mt, It),
                                    (Li = As(c)),
                                    (Vt = ai(c, !0)),
                                    (dn = W && Di(O, ys ? ne : At)()),
                                    _
                                        ? ((xt = [_ + P.os2, pt + ut + Ot]),
                                          (xt.t = Mt),
                                          (Nt = _ === Tt ? nn(c, P) + pt + ut : 0),
                                          Nt &&
                                              (xt.push(P.d, Nt + Ot),
                                              Mt.style.flexBasis !== 'auto' && (Mt.style.flexBasis = Nt + Ot)),
                                          Tr(xt),
                                          ye &&
                                              $.forEach(function (yi) {
                                                  yi.pin === ye && yi.vars.pinSpacing !== !1 && (yi._subPinOffset = !0);
                                              }),
                                          W && bt(We))
                                        : ((Nt = nn(c, P)),
                                          Nt && Mt.style.flexBasis !== 'auto' && (Mt.style.flexBasis = Nt + Ot)),
                                    W &&
                                        ((Ht = {
                                            top: Vt.top + (ys ? Ii - J : dn) + Ot,
                                            left: Vt.left + (ys ? dn : Ii - J) + Ot,
                                            boxSizing: 'border-box',
                                            position: 'fixed',
                                        }),
                                        (Ht[Qi] = Ht['max' + Mr] = Math.ceil(Vt.width) + Ot),
                                        (Ht[Zi] = Ht['max' + Do] = Math.ceil(Vt.height) + Ot),
                                        (Ht[Me] = Ht[Me + is] = Ht[Me + ts] = Ht[Me + rs] = Ht[Me + es] = '0'),
                                        (Ht[Tt] = It[Tt]),
                                        (Ht[Tt + is] = It[Tt + is]),
                                        (Ht[Tt + ts] = It[Tt + ts]),
                                        (Ht[Tt + rs] = It[Tt + rs]),
                                        (Ht[Tt + es] = It[Tt + es]),
                                        (_i = Qh(ei, Ht, y)),
                                        re && bt(0)),
                                    r
                                        ? ((Bo = r._initted),
                                          bn(1),
                                          r.render(r.duration(), !0, !0),
                                          (ii = yt(P.a) - Oe + pt + ut),
                                          (ri = Math.abs(pt - ii) > 1),
                                          W && ri && _i.splice(_i.length - 2, 2),
                                          r.render(0, !0, !0),
                                          Bo || r.invalidate(!0),
                                          r.parent || r.totalTime(r.totalTime()),
                                          bn(0))
                                        : (ii = pt),
                                    He &&
                                        (He.value
                                            ? (He.style['overflow' + P.a.toUpperCase()] = He.value)
                                            : He.style.removeProperty('overflow-' + P.a)));
                            else if (d && bt() && !x)
                                for (Vt = d.parentNode; Vt && Vt !== et; )
                                    (Vt._pinOffset && ((J -= Vt._pinOffset), (mt -= Vt._pinOffset)),
                                        (Vt = Vt.parentNode));
                            (Lr &&
                                Lr.forEach(function (yi) {
                                    return yi.revert(!1, !0);
                                }),
                                (g.start = J),
                                (g.end = mt),
                                (Zt = le = re ? We : bt()),
                                !x && !re && (Zt < We && bt(We), (g.scroll.rec = 0)),
                                g.revert(!1, !0),
                                (zt = Ut()),
                                Be && ((lt = -1), Be.restart(!0)),
                                ($t = 0),
                                r &&
                                    z &&
                                    (r._initted || Ni) &&
                                    r.progress() !== Ni &&
                                    r.progress(Ni || 0, !0).render(r.time(), !0, !0),
                                (Xt || Yt !== g.progress || x || p || (r && !r._initted)) &&
                                    (r &&
                                        !z &&
                                        (r._initted || Yt || r.vars.immediateRender !== !1) &&
                                        r.totalProgress(x && J < -0.001 && !Yt ? M.utils.normalize(J, mt, 0) : Yt, !0),
                                    (g.progress = Xt || (Zt - J) / pt === Yt ? 0 : Yt)),
                                c && _ && (Mt._pinOffset = Math.round(g.progress * ii)),
                                j && j.invalidate(),
                                isNaN(Fr) ||
                                    ((Fr -= M.getProperty(S, P.p)),
                                    (vs -= M.getProperty(me, P.p)),
                                    Ms(S, P, Fr),
                                    Ms(ue, P, Fr - (q || 0)),
                                    Ms(me, P, vs),
                                    Ms(ge, P, vs - (q || 0))),
                                Xt && !re && g.update(),
                                h && !re && !pi && ((pi = !0), h(g), (pi = !1)));
                        }
                    }),
                    (g.getVelocity = function () {
                        return ((bt() - le) / (Ut() - qr)) * 1e3 || 0;
                    }),
                    (g.endAnimation = function () {
                        (Ir(g.callbackAnimation),
                            r &&
                                (j
                                    ? j.progress(1)
                                    : r.paused()
                                      ? z || Ir(r, g.direction < 0, 1)
                                      : Ir(r, r.reversed())));
                    }),
                    (g.labelToScroll = function (A) {
                        return (r && r.labels && (J || g.refresh() || J) + (r.labels[A] / r.duration()) * pt) || 0;
                    }),
                    (g.getTrailing = function (A) {
                        var Y = $.indexOf(g),
                            F = g.direction > 0 ? $.slice(0, Y).reverse() : $.slice(Y + 1);
                        return (
                            we(A)
                                ? F.filter(function (q) {
                                      return q.vars.preventOverlaps === A;
                                  })
                                : F
                        ).filter(function (q) {
                            return g.direction > 0 ? q.end <= J : q.start >= mt;
                        });
                    }),
                    (g.update = function (A, Y, F) {
                        if (!(x && !F && !A)) {
                            var q = re === !0 ? We : g.scroll(),
                                Dt = A ? 0 : (q - J) / pt,
                                Q = Dt < 0 ? 0 : Dt > 1 ? 1 : Dt || 0,
                                vt = g.progress,
                                Xt,
                                _t,
                                ut,
                                rt,
                                Ye,
                                ct,
                                ye,
                                Xe;
                            if (
                                (Y &&
                                    ((le = Zt),
                                    (Zt = x ? bt() : q),
                                    v && ((Fi = mi), (mi = r && !z ? r.totalProgress() : Q))),
                                m &&
                                    c &&
                                    !$t &&
                                    !Ts &&
                                    ze &&
                                    (!Q && J < q + ((q - le) / (Ut() - qr)) * m
                                        ? (Q = 1e-4)
                                        : Q === 1 && mt > q + ((q - le) / (Ut() - qr)) * m && (Q = 0.9999)),
                                Q !== vt && g.enabled)
                            ) {
                                if (
                                    ((Xt = g.isActive = !!Q && Q < 1),
                                    (_t = !!vt && vt < 1),
                                    (ct = Xt !== _t),
                                    (Ye = ct || !!Q != !!vt),
                                    (g.direction = Q > vt ? 1 : -1),
                                    (g.progress = Q),
                                    Ye &&
                                        !$t &&
                                        ((ut = Q && !vt ? 0 : Q === 1 ? 1 : vt === 1 ? 2 : 3),
                                        z &&
                                            ((rt = (!ct && R[ut + 1] !== 'none' && R[ut + 1]) || R[ut]),
                                            (Xe = r && (rt === 'complete' || rt === 'reset' || rt in r)))),
                                    k &&
                                        (ct || Xe) &&
                                        (Xe || f || !r) &&
                                        (jt(k)
                                            ? k(g)
                                            : g.getTrailing(k).forEach(function (Ii) {
                                                  return Ii.endAnimation();
                                              })),
                                    z ||
                                        (j && !$t && !Ts
                                            ? (j._dp._time - j._start !== j._time && j.render(j._dp._time - j._start),
                                              j.resetTo
                                                  ? j.resetTo('totalProgress', Q, r._tTime / r._tDur)
                                                  : ((j.vars.totalProgress = Q), j.invalidate().restart()))
                                            : r && r.totalProgress(Q, !!($t && (zt || A)))),
                                    c)
                                ) {
                                    if ((A && _ && (Mt.style[_ + P.os2] = Dr), !W)) Ne(Vr(Oe + ii * Q));
                                    else if (Ye) {
                                        if (((ye = !A && Q > vt && mt + 1 > q && q + 1 >= Ke(O, P)), y))
                                            if (!A && (Xt || ye)) {
                                                var Nt = ai(c, !0),
                                                    It = q - J;
                                                ga(
                                                    c,
                                                    et,
                                                    Nt.top + (P === At ? It : 0) + Ot,
                                                    Nt.left + (P === At ? 0 : It) + Ot,
                                                );
                                            } else ga(c, Mt);
                                        (Tr(Xt || ye ? _i : Li),
                                            (ri && Q < 1 && Xt) || Ne(Oe + (Q === 1 && !ye ? ii : 0)));
                                    }
                                }
                                (v && !Qt.tween && !$t && !Ts && Be.restart(!0),
                                    a &&
                                        (ct || (E && Q && (Q < 1 || !xn))) &&
                                        fs(a.targets).forEach(function (Ii) {
                                            return Ii.classList[Xt || E ? 'add' : 'remove'](a.className);
                                        }),
                                    o && !z && !A && o(g),
                                    Ye && !$t
                                        ? (z &&
                                              (Xe &&
                                                  (rt === 'complete'
                                                      ? r.pause().totalProgress(1)
                                                      : rt === 'reset'
                                                        ? r.restart(!0).pause()
                                                        : rt === 'restart'
                                                          ? r.restart(!0)
                                                          : r[rt]()),
                                              o && o(g)),
                                          (ct || !xn) &&
                                              (u && ct && En(g, u),
                                              B[ut] && En(g, B[ut]),
                                              E && (Q === 1 ? g.kill(!1, 1) : (B[ut] = 0)),
                                              ct || ((ut = Q === 1 ? 1 : 3), B[ut] && En(g, B[ut]))),
                                          C &&
                                              !Xt &&
                                              Math.abs(g.getVelocity()) > (Hr(C) ? C : 2500) &&
                                              (Ir(g.callbackAnimation),
                                              j ? j.progress(1) : Ir(r, rt === 'reverse' ? 1 : !Q, 1)))
                                        : z && o && !$t && o(g));
                            }
                            if (or) {
                                var Vt = x ? (q / x.duration()) * (x._caScrollDist || 0) : q;
                                (ms(Vt + (S._isFlipped ? 1 : 0)), or(Vt));
                            }
                            lr && lr((-q / x.duration()) * (x._caScrollDist || 0));
                        }
                    }),
                    (g.enable = function (A, Y) {
                        g.enabled ||
                            ((g.enabled = !0),
                            Lt(O, 'resize', $r),
                            I || Lt(O, 'scroll', cr),
                            K && Lt(n, 'refreshInit', K),
                            A !== !1 && ((g.progress = Yt = 0), (Zt = le = lt = bt())),
                            Y !== !1 && g.refresh());
                    }),
                    (g.getTween = function (A) {
                        return A && Qt ? Qt.tween : j;
                    }),
                    (g.setPositions = function (A, Y, F, q) {
                        if (x) {
                            var Dt = x.scrollTrigger,
                                Q = x.duration(),
                                vt = Dt.end - Dt.start;
                            ((A = Dt.start + (vt * A) / Q), (Y = Dt.start + (vt * Y) / Q));
                        }
                        (g.refresh(!1, !1, {start: aa(A, F && !!g._startClamp), end: aa(Y, F && !!g._endClamp)}, q),
                            g.update());
                    }),
                    (g.adjustPinSpacing = function (A) {
                        if (xt && A) {
                            var Y = xt.indexOf(P.d) + 1;
                            ((xt[Y] = parseFloat(xt[Y]) + A + Ot), (xt[1] = parseFloat(xt[1]) + A + Ot), Tr(xt));
                        }
                    }),
                    (g.disable = function (A, Y) {
                        if (
                            g.enabled &&
                            (A !== !1 && g.revert(!0, !0),
                            (g.enabled = g.isActive = !1),
                            Y || (j && j.pause()),
                            (We = 0),
                            qt && (qt.uncache = 1),
                            K && Rt(n, 'refreshInit', K),
                            Be && (Be.pause(), Qt.tween && Qt.tween.kill() && (Qt.tween = 0)),
                            !I)
                        ) {
                            for (var F = $.length; F--; ) if ($[F].scroller === O && $[F] !== g) return;
                            (Rt(O, 'resize', $r), I || Rt(O, 'scroll', cr));
                        }
                    }),
                    (g.kill = function (A, Y) {
                        (g.disable(A, Y), j && !Y && j.kill(), l && delete Jn[l]);
                        var F = $.indexOf(g);
                        (F >= 0 && $.splice(F, 1),
                            F === ie && Ys > 0 && ie--,
                            (F = 0),
                            $.forEach(function (q) {
                                return q.scroller === g.scroller && (F = 1);
                            }),
                            F || re || (g.scroll.rec = 0),
                            r && ((r.scrollTrigger = null), A && r.revert({kill: !1}), Y || r.kill()),
                            ue &&
                                [ue, ge, S, me].forEach(function (q) {
                                    return q.parentNode && q.parentNode.removeChild(q);
                                }),
                            ss === g && (ss = 0),
                            c &&
                                (qt && (qt.uncache = 1),
                                (F = 0),
                                $.forEach(function (q) {
                                    return q.pin === c && F++;
                                }),
                                F || (qt.spacer = 0)),
                            i.onKill && i.onKill(g));
                    }),
                    $.push(g),
                    g.enable(!1, !1),
                    si && si(g),
                    r && r.add && !pt)
                ) {
                    var tt = g.update;
                    ((g.update = function () {
                        ((g.update = tt), G.cache++, J || mt || g.refresh());
                    }),
                        M.delayedCall(0.01, g.update),
                        (pt = 0.01),
                        (J = mt = 0));
                } else g.refresh();
                c && Gh();
            }),
            (n.register = function (i) {
                return (pr || ((M = i || jl()), Gl() && window.document && n.enable(), (pr = Xr)), pr);
            }),
            (n.defaults = function (i) {
                if (i) for (var r in i) Ps[r] = i[r];
                return Ps;
            }),
            (n.disable = function (i, r) {
                ((Xr = 0),
                    $.forEach(function (o) {
                        return o[r ? 'kill' : 'disable'](i);
                    }),
                    Rt(U, 'wheel', cr),
                    Rt(at, 'scroll', cr),
                    clearInterval(xs),
                    Rt(at, 'touchcancel', Ue),
                    Rt(et, 'touchstart', Ue),
                    Cs(Rt, at, 'pointerdown,touchstart,mousedown', la),
                    Cs(Rt, at, 'pointerup,touchend,mouseup', ua),
                    rn.kill(),
                    Es(Rt));
                for (var s = 0; s < G.length; s += 3) (ks(Rt, G[s], G[s + 1]), ks(Rt, G[s], G[s + 2]));
            }),
            (n.enable = function () {
                if (
                    ((U = window),
                    (at = document),
                    (be = at.documentElement),
                    (et = at.body),
                    M &&
                        ((fs = M.utils.toArray),
                        (Jr = M.utils.clamp),
                        (Qn = M.core.context || Ue),
                        (bn = M.core.suppressOverwrites || Ue),
                        (Po = U.history.scrollRestoration || 'auto'),
                        (to = U.pageYOffset || 0),
                        M.core.globals('ScrollTrigger', n),
                        et))
                ) {
                    ((Xr = 1),
                        (xr = document.createElement('div')),
                        (xr.style.height = '100vh'),
                        (xr.style.position = 'absolute'),
                        su(),
                        Yh(),
                        St.register(M),
                        (n.isTouch = St.isTouch),
                        (wi = St.isTouch && /(iPad|iPhone|iPod|Mac)/g.test(navigator.userAgent)),
                        (Kn = St.isTouch === 1),
                        Lt(U, 'wheel', cr),
                        (ko = [U, at, be, et]),
                        M.matchMedia
                            ? ((n.matchMedia = function (u) {
                                  var h = M.matchMedia(),
                                      f;
                                  for (f in u) h.add(f, u[f]);
                                  return h;
                              }),
                              M.addEventListener('matchMediaInit', function () {
                                  return Lo();
                              }),
                              M.addEventListener('matchMediaRevert', function () {
                                  return iu();
                              }),
                              M.addEventListener('matchMedia', function () {
                                  ($i(0, 1), rr('matchMedia'));
                              }),
                              M.matchMedia().add('(orientation: portrait)', function () {
                                  return (Cn(), Cn);
                              }))
                            : console.warn('Requires GSAP 3.11.0 or later'),
                        Cn(),
                        Lt(at, 'scroll', cr));
                    var i = et.hasAttribute('style'),
                        r = et.style,
                        s = r.borderTopStyle,
                        o = M.core.Animation.prototype,
                        a,
                        l;
                    for (
                        o.revert ||
                            Object.defineProperty(o, 'revert', {
                                value: function () {
                                    return this.time(-0.01, !0);
                                },
                            }),
                            r.borderTopStyle = 'solid',
                            a = ai(et),
                            At.m = Math.round(a.top + At.sc()) || 0,
                            ne.m = Math.round(a.left + ne.sc()) || 0,
                            s ? (r.borderTopStyle = s) : r.removeProperty('border-top-style'),
                            i || (et.setAttribute('style', ''), et.removeAttribute('style')),
                            xs = setInterval(fa, 250),
                            M.delayedCall(0.5, function () {
                                return (Ts = 0);
                            }),
                            Lt(at, 'touchcancel', Ue),
                            Lt(et, 'touchstart', Ue),
                            Cs(Lt, at, 'pointerdown,touchstart,mousedown', la),
                            Cs(Lt, at, 'pointerup,touchend,mouseup', ua),
                            jn = M.utils.checkPrefix('transform'),
                            qs.push(jn),
                            pr = Ut(),
                            rn = M.delayedCall(0.2, $i).pause(),
                            _r = [
                                at,
                                'visibilitychange',
                                function () {
                                    var u = U.innerWidth,
                                        h = U.innerHeight;
                                    at.hidden ? ((sa = u), (na = h)) : (sa !== u || na !== h) && $r();
                                },
                                at,
                                'DOMContentLoaded',
                                $i,
                                U,
                                'load',
                                $i,
                                U,
                                'resize',
                                $r,
                            ],
                            Es(Lt),
                            $.forEach(function (u) {
                                return u.enable(0, 1);
                            }),
                            l = 0;
                        l < G.length;
                        l += 3
                    )
                        (ks(Rt, G[l], G[l + 1]), ks(Rt, G[l], G[l + 2]));
                }
            }),
            (n.config = function (i) {
                'limitCallbacks' in i && (xn = !!i.limitCallbacks);
                var r = i.syncInterval;
                ((r && clearInterval(xs)) || ((xs = r) && setInterval(fa, r)),
                    'ignoreMobileResize' in i && (Kn = n.isTouch === 1 && i.ignoreMobileResize),
                    'autoRefreshEvents' in i &&
                        (Es(Rt) || Es(Lt, i.autoRefreshEvents || 'none'),
                        (Hl = (i.autoRefreshEvents + '').indexOf('resize') === -1)));
            }),
            (n.scrollerProxy = function (i, r) {
                var s = he(i),
                    o = G.indexOf(s),
                    a = er(s);
                (~o && G.splice(o, a ? 6 : 2), r && (a ? Ze.unshift(U, r, et, r, be, r) : Ze.unshift(s, r)));
            }),
            (n.clearMatchMedia = function (i) {
                $.forEach(function (r) {
                    return r._ctx && r._ctx.query === i && r._ctx.kill(!0, !0);
                });
            }),
            (n.isInViewport = function (i, r, s) {
                var o = (we(i) ? he(i) : i).getBoundingClientRect(),
                    a = o[s ? Qi : Zi] * r || 0;
                return s ? o.right - a > 0 && o.left + a < U.innerWidth : o.bottom - a > 0 && o.top + a < U.innerHeight;
            }),
            (n.positionInViewport = function (i, r, s) {
                we(i) && (i = he(i));
                var o = i.getBoundingClientRect(),
                    a = o[s ? Qi : Zi],
                    l =
                        r == null
                            ? a / 2
                            : r in on
                              ? on[r] * a
                              : ~r.indexOf('%')
                                ? (parseFloat(r) * a) / 100
                                : parseFloat(r) || 0;
                return s ? (o.left + l) / U.innerWidth : (o.top + l) / U.innerHeight;
            }),
            (n.killAll = function (i) {
                if (
                    ($.slice(0).forEach(function (s) {
                        return s.vars.id !== 'ScrollSmoother' && s.kill();
                    }),
                    i !== !0)
                ) {
                    var r = ir.killAll || [];
                    ((ir = {}),
                        r.forEach(function (s) {
                            return s();
                        }));
                }
            }),
            n
        );
    })();
L.version = '3.13.0';
L.saveStyles = function (n) {
    return n
        ? fs(n).forEach(function (t) {
              if (t && t.style) {
                  var e = ve.indexOf(t);
                  (e >= 0 && ve.splice(e, 5),
                      ve.push(t, t.style.cssText, t.getBBox && t.getAttribute('transform'), M.core.getCache(t), Qn()));
              }
          })
        : ve;
};
L.revert = function (n, t) {
    return Lo(!n, t);
};
L.create = function (n, t) {
    return new L(n, t);
};
L.refresh = function (n) {
    return n ? $r(!0) : (pr || L.register()) && $i(!0);
};
L.update = function (n) {
    return ++G.cache && hi(n === !0 ? 2 : 0);
};
L.clearScrollMemory = ru;
L.maxScroll = function (n, t) {
    return Ke(n, t ? ne : At);
};
L.getScrollFunc = function (n, t) {
    return Di(he(n), t ? ne : At);
};
L.getById = function (n) {
    return Jn[n];
};
L.getAll = function () {
    return $.filter(function (n) {
        return n.vars.id !== 'ScrollSmoother';
    });
};
L.isScrolling = function () {
    return !!ze;
};
L.snapDirectional = Ro;
L.addEventListener = function (n, t) {
    var e = ir[n] || (ir[n] = []);
    ~e.indexOf(t) || e.push(t);
};
L.removeEventListener = function (n, t) {
    var e = ir[n],
        i = e && e.indexOf(t);
    i >= 0 && e.splice(i, 1);
};
L.batch = function (n, t) {
    var e = [],
        i = {},
        r = t.interval || 0.016,
        s = t.batchMax || 1e9,
        o = function (u, h) {
            var f = [],
                d = [],
                c = M.delayedCall(r, function () {
                    (h(f, d), (f = []), (d = []));
                }).pause();
            return function (_) {
                (f.length || c.restart(!0), f.push(_.trigger), d.push(_), s <= f.length && c.progress(1));
            };
        },
        a;
    for (a in t) i[a] = a.substr(0, 2) === 'on' && jt(t[a]) && a !== 'onRefreshInit' ? o(a, t[a]) : t[a];
    return (
        jt(s) &&
            ((s = s()),
            Lt(L, 'refresh', function () {
                return (s = t.batchMax());
            })),
        fs(n).forEach(function (l) {
            var u = {};
            for (a in i) u[a] = i[a];
            ((u.trigger = l), e.push(L.create(u)));
        }),
        e
    );
};
var ya = function (t, e, i, r) {
        return (e > r ? t(r) : e < 0 && t(0), i > r ? (r - e) / (i - e) : i < 0 ? e / (e - i) : 1);
    },
    Pn = function n(t, e) {
        (e === !0
            ? t.style.removeProperty('touch-action')
            : (t.style.touchAction = e === !0 ? 'auto' : e ? 'pan-' + e + (St.isTouch ? ' pinch-zoom' : '') : 'none'),
            t === be && n(et, e));
    },
    Ds = {auto: 1, scroll: 1},
    Jh = function (t) {
        var e = t.event,
            i = t.target,
            r = t.axis,
            s = (e.changedTouches ? e.changedTouches[0] : e).target,
            o = s._gsap || M.core.getCache(s),
            a = Ut(),
            l;
        if (!o._isScrollT || a - o._isScrollT > 2e3) {
            for (
                ;
                s &&
                s !== et &&
                ((s.scrollHeight <= s.clientHeight && s.scrollWidth <= s.clientWidth) ||
                    !(Ds[(l = De(s)).overflowY] || Ds[l.overflowX]));

            )
                s = s.parentNode;
            ((o._isScroll = s && s !== i && !er(s) && (Ds[(l = De(s)).overflowY] || Ds[l.overflowX])),
                (o._isScrollT = a));
        }
        (o._isScroll || r === 'x') && (e.stopPropagation(), (e._gsapAllow = !0));
    },
    ou = function (t, e, i, r) {
        return St.create({
            target: t,
            capture: !0,
            debounce: !1,
            lockAxis: !0,
            type: e,
            onWheel: (r = r && Jh),
            onPress: r,
            onDrag: r,
            onScroll: r,
            onEnable: function () {
                return i && Lt(at, St.eventTypes[0], wa, !1, !0);
            },
            onDisable: function () {
                return Rt(at, St.eventTypes[0], wa, !0);
            },
        });
    },
    tc = /(input|label|select|textarea)/i,
    va,
    wa = function (t) {
        var e = tc.test(t.target.tagName);
        (e || va) && ((t._gsapAllow = !0), (va = e));
    },
    ec = function (t) {
        (Xi(t) || (t = {}),
            (t.preventDefault = t.isNormalizer = t.allowClicks = !0),
            t.type || (t.type = 'wheel,touch'),
            (t.debounce = !!t.debounce),
            (t.id = t.id || 'normalizer'));
        var e = t,
            i = e.normalizeScrollX,
            r = e.momentum,
            s = e.allowNestedScroll,
            o = e.onRelease,
            a,
            l,
            u = he(t.target) || be,
            h = M.core.globals().ScrollSmoother,
            f = h && h.get(),
            d = wi && ((t.content && he(t.content)) || (f && t.content !== !1 && !f.smooth() && f.content())),
            c = Di(u, At),
            _ = Di(u, ne),
            p = 1,
            m =
                (St.isTouch && U.visualViewport ? U.visualViewport.scale * U.visualViewport.width : U.outerWidth) /
                U.innerWidth,
            w = 0,
            b = jt(r)
                ? function () {
                      return r(a);
                  }
                : function () {
                      return r || 2.8;
                  },
            E,
            v,
            y = ou(u, t.type, !0, s),
            T = function () {
                return (v = !1);
            },
            x = Ue,
            C = Ue,
            k = function () {
                ((l = Ke(u, At)), (C = Jr(wi ? 1 : 0, l)), i && (x = Jr(0, Ke(u, ne))), (E = Ji));
            },
            P = function () {
                ((d._gsap.y = Vr(parseFloat(d._gsap.y) + c.offset) + 'px'),
                    (d.style.transform =
                        'matrix3d(1, 0, 0, 0, 0, 1, 0, 0, 0, 0, 1, 0, 0, ' + parseFloat(d._gsap.y) + ', 0, 1)'),
                    (c.offset = c.cacheID = 0));
            },
            z = function () {
                if (v) {
                    requestAnimationFrame(T);
                    var H = Vr(a.deltaY / 2),
                        X = C(c.v - H);
                    if (d && X !== c.v + c.offset) {
                        c.offset = X - c.v;
                        var g = Vr((parseFloat(d && d._gsap.y) || 0) - c.offset);
                        ((d.style.transform = 'matrix3d(1, 0, 0, 0, 0, 1, 0, 0, 0, 0, 1, 0, 0, ' + g + ', 0, 1)'),
                            (d._gsap.y = g + 'px'),
                            (c.cacheID = G.cache),
                            hi());
                    }
                    return !0;
                }
                (c.offset && P(), (v = !0));
            },
            O,
            D,
            I,
            W,
            B = function () {
                (k(),
                    O.isActive() && O.vars.scrollY > l && (c() > l ? O.progress(1) && c(l) : O.resetTo('scrollY', l)));
            };
        return (
            d && M.set(d, {y: '+=0'}),
            (t.ignoreCheck = function (R) {
                return (
                    (wi && R.type === 'touchmove' && z()) ||
                    (p > 1.05 && R.type !== 'touchstart') ||
                    a.isGesturing ||
                    (R.touches && R.touches.length > 1)
                );
            }),
            (t.onPress = function () {
                v = !1;
                var R = p;
                ((p = Vr(((U.visualViewport && U.visualViewport.scale) || 1) / m)),
                    O.pause(),
                    R !== p && Pn(u, p > 1.01 ? !0 : i ? !1 : 'x'),
                    (D = _()),
                    (I = c()),
                    k(),
                    (E = Ji));
            }),
            (t.onRelease = t.onGestureStart =
                function (R, H) {
                    if ((c.offset && P(), !H)) W.restart(!0);
                    else {
                        G.cache++;
                        var X = b(),
                            g,
                            K;
                        (i &&
                            ((g = _()),
                            (K = g + (X * 0.05 * -R.velocityX) / 0.227),
                            (X *= ya(_, g, K, Ke(u, ne))),
                            (O.vars.scrollX = x(K))),
                            (g = c()),
                            (K = g + (X * 0.05 * -R.velocityY) / 0.227),
                            (X *= ya(c, g, K, Ke(u, At))),
                            (O.vars.scrollY = C(K)),
                            O.invalidate().duration(X).play(0.01),
                            ((wi && O.vars.scrollY >= l) || g >= l - 1) && M.to({}, {onUpdate: B, duration: X}));
                    }
                    o && o(R);
                }),
            (t.onWheel = function () {
                (O._ts && O.pause(), Ut() - w > 1e3 && ((E = 0), (w = Ut())));
            }),
            (t.onChange = function (R, H, X, g, K) {
                if ((Ji !== E && k(), H && i && _(x(g[2] === H ? D + (R.startX - R.x) : _() + H - g[1])), X)) {
                    c.offset && P();
                    var ot = K[2] === X,
                        kt = ot ? I + R.startY - R.y : c() + X - K[1],
                        lt = C(kt);
                    (ot && kt !== lt && (I += lt - kt), c(lt));
                }
                (X || H) && hi();
            }),
            (t.onEnable = function () {
                (Pn(u, i ? !1 : 'x'),
                    L.addEventListener('refresh', B),
                    Lt(U, 'resize', B),
                    c.smooth && ((c.target.style.scrollBehavior = 'auto'), (c.smooth = _.smooth = !1)),
                    y.enable());
            }),
            (t.onDisable = function () {
                (Pn(u, !0), Rt(U, 'resize', B), L.removeEventListener('refresh', B), y.kill());
            }),
            (t.lockAxis = t.lockAxis !== !1),
            (a = new St(t)),
            (a.iOS = wi),
            wi && !c() && c(1),
            wi && M.ticker.add(Ue),
            (W = a._dc),
            (O = M.to(a, {
                ease: 'power4',
                paused: !0,
                inherit: !1,
                scrollX: i ? '+=0.1' : '+=0',
                scrollY: '+=0.1',
                modifiers: {
                    scrollY: nu(c, c(), function () {
                        return O.pause();
                    }),
                },
                onUpdate: hi,
                onComplete: W.vars.onComplete,
            })),
            a
        );
    };
L.sort = function (n) {
    if (jt(n)) return $.sort(n);
    var t = U.pageYOffset || 0;
    return (
        L.getAll().forEach(function (e) {
            return (e._sortY = e.trigger ? t + e.trigger.getBoundingClientRect().top : e.start + U.innerHeight);
        }),
        $.sort(
            n ||
                function (e, i) {
                    return (
                        (e.vars.refreshPriority || 0) * -1e6 +
                        (e.vars.containerAnimation ? 1e6 : e._sortY) -
                        ((i.vars.containerAnimation ? 1e6 : i._sortY) + (i.vars.refreshPriority || 0) * -1e6)
                    );
                },
        )
    );
};
L.observe = function (n) {
    return new St(n);
};
L.normalizeScroll = function (n) {
    if (typeof n > 'u') return ee;
    if (n === !0 && ee) return ee.enable();
    if (n === !1) {
        (ee && ee.kill(), (ee = n));
        return;
    }
    var t = n instanceof St ? n : ec(n);
    return (ee && ee.target === t.target && ee.kill(), er(t.target) && (ee = t), t);
};
L.core = {
    _getVelocityProp: Gn,
    _inputObserver: ou,
    _scrollers: G,
    _proxies: Ze,
    bridge: {
        ss: function () {
            (ze || rr('scrollStart'), (ze = Ut()));
        },
        ref: function () {
            return $t;
        },
    },
};
jl() && M.registerPlugin(L);
var ic = '1.3.11';
function au(n, t, e) {
    return Math.max(n, Math.min(t, e));
}
function rc(n, t, e) {
    return (1 - e) * n + e * t;
}
function sc(n, t, e, i) {
    return rc(n, t, 1 - Math.exp(-e * i));
}
function nc(n, t) {
    return ((n % t) + t) % t;
}
var oc = class {
    isRunning = !1;
    value = 0;
    from = 0;
    to = 0;
    currentTime = 0;
    lerp;
    duration;
    easing;
    onUpdate;
    advance(n) {
        if (!this.isRunning) return;
        let t = !1;
        if (this.duration && this.easing) {
            this.currentTime += n;
            const e = au(0, this.currentTime / this.duration, 1);
            t = e >= 1;
            const i = t ? 1 : this.easing(e);
            this.value = this.from + (this.to - this.from) * i;
        } else
            this.lerp
                ? ((this.value = sc(this.value, this.to, this.lerp * 60, n)),
                  Math.round(this.value) === this.to && ((this.value = this.to), (t = !0)))
                : ((this.value = this.to), (t = !0));
        (t && this.stop(), this.onUpdate?.(this.value, t));
    }
    stop() {
        this.isRunning = !1;
    }
    fromTo(n, t, {lerp: e, duration: i, easing: r, onStart: s, onUpdate: o}) {
        ((this.from = this.value = n),
            (this.to = t),
            (this.lerp = e),
            (this.duration = i),
            (this.easing = r),
            (this.currentTime = 0),
            (this.isRunning = !0),
            s?.(),
            (this.onUpdate = o));
    }
};
function ac(n, t) {
    let e;
    return function (...i) {
        let r = this;
        (clearTimeout(e),
            (e = setTimeout(() => {
                ((e = void 0), n.apply(r, i));
            }, t)));
    };
}
var lc = class {
        constructor(n, t, {autoResize: e = !0, debounce: i = 250} = {}) {
            ((this.wrapper = n),
                (this.content = t),
                e &&
                    ((this.debouncedResize = ac(this.resize, i)),
                    this.wrapper instanceof Window
                        ? window.addEventListener('resize', this.debouncedResize, !1)
                        : ((this.wrapperResizeObserver = new ResizeObserver(this.debouncedResize)),
                          this.wrapperResizeObserver.observe(this.wrapper)),
                    (this.contentResizeObserver = new ResizeObserver(this.debouncedResize)),
                    this.contentResizeObserver.observe(this.content)),
                this.resize());
        }
        width = 0;
        height = 0;
        scrollHeight = 0;
        scrollWidth = 0;
        debouncedResize;
        wrapperResizeObserver;
        contentResizeObserver;
        destroy() {
            (this.wrapperResizeObserver?.disconnect(),
                this.contentResizeObserver?.disconnect(),
                this.wrapper === window &&
                    this.debouncedResize &&
                    window.removeEventListener('resize', this.debouncedResize, !1));
        }
        resize = () => {
            (this.onWrapperResize(), this.onContentResize());
        };
        onWrapperResize = () => {
            this.wrapper instanceof Window
                ? ((this.width = window.innerWidth), (this.height = window.innerHeight))
                : ((this.width = this.wrapper.clientWidth), (this.height = this.wrapper.clientHeight));
        };
        onContentResize = () => {
            this.wrapper instanceof Window
                ? ((this.scrollHeight = this.content.scrollHeight), (this.scrollWidth = this.content.scrollWidth))
                : ((this.scrollHeight = this.wrapper.scrollHeight), (this.scrollWidth = this.wrapper.scrollWidth));
        };
        get limit() {
            return {x: this.scrollWidth - this.width, y: this.scrollHeight - this.height};
        }
    },
    lu = class {
        events = {};
        emit(n, ...t) {
            let e = this.events[n] || [];
            for (let i = 0, r = e.length; i < r; i++) e[i]?.(...t);
        }
        on(n, t) {
            return (
                this.events[n]?.push(t) || (this.events[n] = [t]),
                () => {
                    this.events[n] = this.events[n]?.filter((e) => t !== e);
                }
            );
        }
        off(n, t) {
            this.events[n] = this.events[n]?.filter((e) => t !== e);
        }
        destroy() {
            this.events = {};
        }
    },
    Sa = 100 / 6,
    vi = {passive: !1},
    uc = class {
        constructor(n, t = {wheelMultiplier: 1, touchMultiplier: 1}) {
            ((this.element = n),
                (this.options = t),
                window.addEventListener('resize', this.onWindowResize, !1),
                this.onWindowResize(),
                this.element.addEventListener('wheel', this.onWheel, vi),
                this.element.addEventListener('touchstart', this.onTouchStart, vi),
                this.element.addEventListener('touchmove', this.onTouchMove, vi),
                this.element.addEventListener('touchend', this.onTouchEnd, vi));
        }
        touchStart = {x: 0, y: 0};
        lastDelta = {x: 0, y: 0};
        window = {width: 0, height: 0};
        emitter = new lu();
        on(n, t) {
            return this.emitter.on(n, t);
        }
        destroy() {
            (this.emitter.destroy(),
                window.removeEventListener('resize', this.onWindowResize, !1),
                this.element.removeEventListener('wheel', this.onWheel, vi),
                this.element.removeEventListener('touchstart', this.onTouchStart, vi),
                this.element.removeEventListener('touchmove', this.onTouchMove, vi),
                this.element.removeEventListener('touchend', this.onTouchEnd, vi));
        }
        onTouchStart = (n) => {
            const {clientX: t, clientY: e} = n.targetTouches ? n.targetTouches[0] : n;
            ((this.touchStart.x = t),
                (this.touchStart.y = e),
                (this.lastDelta = {x: 0, y: 0}),
                this.emitter.emit('scroll', {deltaX: 0, deltaY: 0, event: n}));
        };
        onTouchMove = (n) => {
            const {clientX: t, clientY: e} = n.targetTouches ? n.targetTouches[0] : n,
                i = -(t - this.touchStart.x) * this.options.touchMultiplier,
                r = -(e - this.touchStart.y) * this.options.touchMultiplier;
            ((this.touchStart.x = t),
                (this.touchStart.y = e),
                (this.lastDelta = {x: i, y: r}),
                this.emitter.emit('scroll', {deltaX: i, deltaY: r, event: n}));
        };
        onTouchEnd = (n) => {
            this.emitter.emit('scroll', {deltaX: this.lastDelta.x, deltaY: this.lastDelta.y, event: n});
        };
        onWheel = (n) => {
            let {deltaX: t, deltaY: e, deltaMode: i} = n;
            const r = i === 1 ? Sa : i === 2 ? this.window.width : 1,
                s = i === 1 ? Sa : i === 2 ? this.window.height : 1;
            ((t *= r),
                (e *= s),
                (t *= this.options.wheelMultiplier),
                (e *= this.options.wheelMultiplier),
                this.emitter.emit('scroll', {deltaX: t, deltaY: e, event: n}));
        };
        onWindowResize = () => {
            this.window = {width: window.innerWidth, height: window.innerHeight};
        };
    },
    ba = (n) => Math.min(1, 1.001 - Math.pow(2, -10 * n)),
    hc = class {
        _isScrolling = !1;
        _isStopped = !1;
        _isLocked = !1;
        _preventNextNativeScrollEvent = !1;
        _resetVelocityTimeout = null;
        __rafID = null;
        isTouching;
        time = 0;
        userData = {};
        lastVelocity = 0;
        velocity = 0;
        direction = 0;
        options;
        targetScroll;
        animatedScroll;
        animate = new oc();
        emitter = new lu();
        dimensions;
        virtualScroll;
        constructor({
            wrapper: n = window,
            content: t = document.documentElement,
            eventsTarget: e = n,
            smoothWheel: i = !0,
            syncTouch: r = !1,
            syncTouchLerp: s = 0.075,
            touchInertiaExponent: o = 1.7,
            duration: a,
            easing: l,
            lerp: u = 0.1,
            infinite: h = !1,
            orientation: f = 'vertical',
            gestureOrientation: d = f === 'horizontal' ? 'both' : 'vertical',
            touchMultiplier: c = 1,
            wheelMultiplier: _ = 1,
            autoResize: p = !0,
            prevent: m,
            virtualScroll: w,
            overscroll: b = !0,
            autoRaf: E = !1,
            anchors: v = !1,
            autoToggle: y = !1,
            allowNestedScroll: T = !1,
            __experimental__naiveDimensions: x = !1,
        } = {}) {
            ((window.lenisVersion = ic),
                (!n || n === document.documentElement) && (n = window),
                typeof a == 'number' && typeof l != 'function'
                    ? (l = ba)
                    : typeof l == 'function' && typeof a != 'number' && (a = 1),
                (this.options = {
                    wrapper: n,
                    content: t,
                    eventsTarget: e,
                    smoothWheel: i,
                    syncTouch: r,
                    syncTouchLerp: s,
                    touchInertiaExponent: o,
                    duration: a,
                    easing: l,
                    lerp: u,
                    infinite: h,
                    gestureOrientation: d,
                    orientation: f,
                    touchMultiplier: c,
                    wheelMultiplier: _,
                    autoResize: p,
                    prevent: m,
                    virtualScroll: w,
                    overscroll: b,
                    autoRaf: E,
                    anchors: v,
                    autoToggle: y,
                    allowNestedScroll: T,
                    __experimental__naiveDimensions: x,
                }),
                (this.dimensions = new lc(n, t, {autoResize: p})),
                this.updateClassName(),
                (this.targetScroll = this.animatedScroll = this.actualScroll),
                this.options.wrapper.addEventListener('scroll', this.onNativeScroll, !1),
                this.options.wrapper.addEventListener('scrollend', this.onScrollEnd, {capture: !0}),
                this.options.anchors &&
                    this.options.wrapper === window &&
                    this.options.wrapper.addEventListener('click', this.onClick, !1),
                this.options.wrapper.addEventListener('pointerdown', this.onPointerDown, !1),
                (this.virtualScroll = new uc(e, {touchMultiplier: c, wheelMultiplier: _})),
                this.virtualScroll.on('scroll', this.onVirtualScroll),
                this.options.autoToggle &&
                    this.rootElement.addEventListener('transitionend', this.onTransitionEnd, {passive: !0}),
                this.options.autoRaf && (this.__rafID = requestAnimationFrame(this.raf)));
        }
        destroy() {
            (this.emitter.destroy(),
                this.options.wrapper.removeEventListener('scroll', this.onNativeScroll, !1),
                this.options.wrapper.removeEventListener('scrollend', this.onScrollEnd, {capture: !0}),
                this.options.wrapper.removeEventListener('pointerdown', this.onPointerDown, !1),
                this.options.anchors &&
                    this.options.wrapper === window &&
                    this.options.wrapper.removeEventListener('click', this.onClick, !1),
                this.virtualScroll.destroy(),
                this.dimensions.destroy(),
                this.cleanUpClassName(),
                this.__rafID && cancelAnimationFrame(this.__rafID));
        }
        on(n, t) {
            return this.emitter.on(n, t);
        }
        off(n, t) {
            return this.emitter.off(n, t);
        }
        onScrollEnd = (n) => {
            n instanceof CustomEvent ||
                ((this.isScrolling === 'smooth' || this.isScrolling === !1) && n.stopPropagation());
        };
        dispatchScrollendEvent = () => {
            this.options.wrapper.dispatchEvent(
                new CustomEvent('scrollend', {bubbles: this.options.wrapper === window, detail: {lenisScrollEnd: !0}}),
            );
        };
        onTransitionEnd = (n) => {
            if (n.propertyName.includes('overflow')) {
                const t = this.isHorizontal ? 'overflow-x' : 'overflow-y',
                    e = getComputedStyle(this.rootElement)[t];
                ['hidden', 'clip'].includes(e) ? this.internalStop() : this.internalStart();
            }
        };
        setScroll(n) {
            this.isHorizontal
                ? this.options.wrapper.scrollTo({left: n, behavior: 'instant'})
                : this.options.wrapper.scrollTo({top: n, behavior: 'instant'});
        }
        onClick = (n) => {
            const e = n
                .composedPath()
                .find(
                    (i) =>
                        i instanceof HTMLAnchorElement &&
                        (i.getAttribute('href')?.startsWith('#') ||
                            i.getAttribute('href')?.startsWith('/#') ||
                            i.getAttribute('href')?.startsWith('./#')),
                );
            if (e) {
                const i = e.getAttribute('href');
                if (i) {
                    const r =
                        typeof this.options.anchors == 'object' && this.options.anchors ? this.options.anchors : void 0;
                    let s = `#${i.split('#')[1]}`;
                    (['#', '/#', './#', '#top', '/#top', './#top'].includes(i) && (s = 0), this.scrollTo(s, r));
                }
            }
        };
        onPointerDown = (n) => {
            n.button === 1 && this.reset();
        };
        onVirtualScroll = (n) => {
            if (typeof this.options.virtualScroll == 'function' && this.options.virtualScroll(n) === !1) return;
            const {deltaX: t, deltaY: e, event: i} = n;
            if (
                (this.emitter.emit('virtual-scroll', {deltaX: t, deltaY: e, event: i}),
                i.ctrlKey || i.lenisStopPropagation)
            )
                return;
            const r = i.type.includes('touch'),
                s = i.type.includes('wheel');
            this.isTouching = i.type === 'touchstart' || i.type === 'touchmove';
            const o = t === 0 && e === 0;
            if (this.options.syncTouch && r && i.type === 'touchstart' && o && !this.isStopped && !this.isLocked) {
                this.reset();
                return;
            }
            const l =
                (this.options.gestureOrientation === 'vertical' && e === 0) ||
                (this.options.gestureOrientation === 'horizontal' && t === 0);
            if (o || l) return;
            let u = i.composedPath();
            u = u.slice(0, u.indexOf(this.rootElement));
            const h = this.options.prevent;
            if (
                u.find(
                    (m) =>
                        m instanceof HTMLElement &&
                        ((typeof h == 'function' && h?.(m)) ||
                            m.hasAttribute?.('data-lenis-prevent') ||
                            (r && m.hasAttribute?.('data-lenis-prevent-touch')) ||
                            (s && m.hasAttribute?.('data-lenis-prevent-wheel')) ||
                            (this.options.allowNestedScroll && this.checkNestedScroll(m, {deltaX: t, deltaY: e}))),
                )
            )
                return;
            if (this.isStopped || this.isLocked) {
                i.cancelable && i.preventDefault();
                return;
            }
            if (!((this.options.syncTouch && r) || (this.options.smoothWheel && s))) {
                ((this.isScrolling = 'native'), this.animate.stop(), (i.lenisStopPropagation = !0));
                return;
            }
            let d = e;
            (this.options.gestureOrientation === 'both'
                ? (d = Math.abs(e) > Math.abs(t) ? e : t)
                : this.options.gestureOrientation === 'horizontal' && (d = t),
                (!this.options.overscroll ||
                    this.options.infinite ||
                    (this.options.wrapper !== window &&
                        this.limit > 0 &&
                        ((this.animatedScroll > 0 && this.animatedScroll < this.limit) ||
                            (this.animatedScroll === 0 && e > 0) ||
                            (this.animatedScroll === this.limit && e < 0)))) &&
                    (i.lenisStopPropagation = !0),
                i.cancelable && i.preventDefault());
            const c = r && this.options.syncTouch,
                p = r && i.type === 'touchend';
            (p && (d = Math.sign(this.velocity) * Math.pow(Math.abs(this.velocity), this.options.touchInertiaExponent)),
                this.scrollTo(this.targetScroll + d, {
                    programmatic: !1,
                    ...(c
                        ? {lerp: p ? this.options.syncTouchLerp : 1}
                        : {lerp: this.options.lerp, duration: this.options.duration, easing: this.options.easing}),
                }));
        };
        resize() {
            (this.dimensions.resize(), (this.animatedScroll = this.targetScroll = this.actualScroll), this.emit());
        }
        emit() {
            this.emitter.emit('scroll', this);
        }
        onNativeScroll = () => {
            if (
                (this._resetVelocityTimeout !== null &&
                    (clearTimeout(this._resetVelocityTimeout), (this._resetVelocityTimeout = null)),
                this._preventNextNativeScrollEvent)
            ) {
                this._preventNextNativeScrollEvent = !1;
                return;
            }
            if (this.isScrolling === !1 || this.isScrolling === 'native') {
                const n = this.animatedScroll;
                ((this.animatedScroll = this.targetScroll = this.actualScroll),
                    (this.lastVelocity = this.velocity),
                    (this.velocity = this.animatedScroll - n),
                    (this.direction = Math.sign(this.animatedScroll - n)),
                    this.isStopped || (this.isScrolling = 'native'),
                    this.emit(),
                    this.velocity !== 0 &&
                        (this._resetVelocityTimeout = setTimeout(() => {
                            ((this.lastVelocity = this.velocity),
                                (this.velocity = 0),
                                (this.isScrolling = !1),
                                this.emit());
                        }, 400)));
            }
        };
        reset() {
            ((this.isLocked = !1),
                (this.isScrolling = !1),
                (this.animatedScroll = this.targetScroll = this.actualScroll),
                (this.lastVelocity = this.velocity = 0),
                this.animate.stop());
        }
        start() {
            if (this.isStopped) {
                if (this.options.autoToggle) {
                    this.rootElement.style.removeProperty('overflow');
                    return;
                }
                this.internalStart();
            }
        }
        internalStart() {
            this.isStopped && (this.reset(), (this.isStopped = !1), this.emit());
        }
        stop() {
            if (!this.isStopped) {
                if (this.options.autoToggle) {
                    this.rootElement.style.setProperty('overflow', 'clip');
                    return;
                }
                this.internalStop();
            }
        }
        internalStop() {
            this.isStopped || (this.reset(), (this.isStopped = !0), this.emit());
        }
        raf = (n) => {
            const t = n - (this.time || n);
            ((this.time = n),
                this.animate.advance(t * 0.001),
                this.options.autoRaf && (this.__rafID = requestAnimationFrame(this.raf)));
        };
        scrollTo(
            n,
            {
                offset: t = 0,
                immediate: e = !1,
                lock: i = !1,
                duration: r = this.options.duration,
                easing: s = this.options.easing,
                lerp: o = this.options.lerp,
                onStart: a,
                onComplete: l,
                force: u = !1,
                programmatic: h = !0,
                userData: f,
            } = {},
        ) {
            if (!((this.isStopped || this.isLocked) && !u)) {
                if (typeof n == 'string' && ['top', 'left', 'start'].includes(n)) n = 0;
                else if (typeof n == 'string' && ['bottom', 'right', 'end'].includes(n)) n = this.limit;
                else {
                    let d;
                    if (
                        (typeof n == 'string'
                            ? (d = document.querySelector(n))
                            : n instanceof HTMLElement && n?.nodeType && (d = n),
                        d)
                    ) {
                        if (this.options.wrapper !== window) {
                            const _ = this.rootElement.getBoundingClientRect();
                            t -= this.isHorizontal ? _.left : _.top;
                        }
                        const c = d.getBoundingClientRect();
                        n = (this.isHorizontal ? c.left : c.top) + this.animatedScroll;
                    }
                }
                if (typeof n == 'number') {
                    if (((n += t), (n = Math.round(n)), this.options.infinite)) {
                        if (h) {
                            this.targetScroll = this.animatedScroll = this.scroll;
                            const d = n - this.animatedScroll;
                            d > this.limit / 2 ? (n = n - this.limit) : d < -this.limit / 2 && (n = n + this.limit);
                        }
                    } else n = au(0, n, this.limit);
                    if (n === this.targetScroll) {
                        (a?.(this), l?.(this));
                        return;
                    }
                    if (((this.userData = f ?? {}), e)) {
                        ((this.animatedScroll = this.targetScroll = n),
                            this.setScroll(this.scroll),
                            this.reset(),
                            this.preventNextNativeScrollEvent(),
                            this.emit(),
                            l?.(this),
                            (this.userData = {}),
                            requestAnimationFrame(() => {
                                this.dispatchScrollendEvent();
                            }));
                        return;
                    }
                    (h || (this.targetScroll = n),
                        typeof r == 'number' && typeof s != 'function'
                            ? (s = ba)
                            : typeof s == 'function' && typeof r != 'number' && (r = 1),
                        this.animate.fromTo(this.animatedScroll, n, {
                            duration: r,
                            easing: s,
                            lerp: o,
                            onStart: () => {
                                (i && (this.isLocked = !0), (this.isScrolling = 'smooth'), a?.(this));
                            },
                            onUpdate: (d, c) => {
                                ((this.isScrolling = 'smooth'),
                                    (this.lastVelocity = this.velocity),
                                    (this.velocity = d - this.animatedScroll),
                                    (this.direction = Math.sign(this.velocity)),
                                    (this.animatedScroll = d),
                                    this.setScroll(this.scroll),
                                    h && (this.targetScroll = d),
                                    c || this.emit(),
                                    c &&
                                        (this.reset(),
                                        this.emit(),
                                        l?.(this),
                                        (this.userData = {}),
                                        requestAnimationFrame(() => {
                                            this.dispatchScrollendEvent();
                                        }),
                                        this.preventNextNativeScrollEvent()));
                            },
                        }));
                }
            }
        }
        preventNextNativeScrollEvent() {
            ((this._preventNextNativeScrollEvent = !0),
                requestAnimationFrame(() => {
                    this._preventNextNativeScrollEvent = !1;
                }));
        }
        checkNestedScroll(n, {deltaX: t, deltaY: e}) {
            const i = Date.now(),
                r = (n._lenis ??= {});
            let s, o, a, l, u, h, f, d;
            const c = this.options.gestureOrientation;
            if (i - (r.time ?? 0) > 2e3) {
                r.time = Date.now();
                const y = window.getComputedStyle(n);
                r.computedStyle = y;
                const T = y.overflowX,
                    x = y.overflowY;
                if (
                    ((s = ['auto', 'overlay', 'scroll'].includes(T)),
                    (o = ['auto', 'overlay', 'scroll'].includes(x)),
                    (r.hasOverflowX = s),
                    (r.hasOverflowY = o),
                    (!s && !o) || (c === 'vertical' && !o) || (c === 'horizontal' && !s))
                )
                    return !1;
                ((u = n.scrollWidth),
                    (h = n.scrollHeight),
                    (f = n.clientWidth),
                    (d = n.clientHeight),
                    (a = u > f),
                    (l = h > d),
                    (r.isScrollableX = a),
                    (r.isScrollableY = l),
                    (r.scrollWidth = u),
                    (r.scrollHeight = h),
                    (r.clientWidth = f),
                    (r.clientHeight = d));
            } else
                ((a = r.isScrollableX),
                    (l = r.isScrollableY),
                    (s = r.hasOverflowX),
                    (o = r.hasOverflowY),
                    (u = r.scrollWidth),
                    (h = r.scrollHeight),
                    (f = r.clientWidth),
                    (d = r.clientHeight));
            if ((!s && !o) || (!a && !l) || (c === 'vertical' && (!o || !l)) || (c === 'horizontal' && (!s || !a)))
                return !1;
            let _;
            if (c === 'horizontal') _ = 'x';
            else if (c === 'vertical') _ = 'y';
            else {
                const y = t !== 0,
                    T = e !== 0;
                (y && s && a && (_ = 'x'), T && o && l && (_ = 'y'));
            }
            if (!_) return !1;
            let p, m, w, b, E;
            if (_ === 'x') ((p = n.scrollLeft), (m = u - f), (w = t), (b = s), (E = a));
            else if (_ === 'y') ((p = n.scrollTop), (m = h - d), (w = e), (b = o), (E = l));
            else return !1;
            return (w > 0 ? p < m : p > 0) && b && E;
        }
        get rootElement() {
            return this.options.wrapper === window ? document.documentElement : this.options.wrapper;
        }
        get limit() {
            return this.options.__experimental__naiveDimensions
                ? this.isHorizontal
                    ? this.rootElement.scrollWidth - this.rootElement.clientWidth
                    : this.rootElement.scrollHeight - this.rootElement.clientHeight
                : this.dimensions.limit[this.isHorizontal ? 'x' : 'y'];
        }
        get isHorizontal() {
            return this.options.orientation === 'horizontal';
        }
        get actualScroll() {
            const n = this.options.wrapper;
            return this.isHorizontal ? (n.scrollX ?? n.scrollLeft) : (n.scrollY ?? n.scrollTop);
        }
        get scroll() {
            return this.options.infinite ? nc(this.animatedScroll, this.limit) : this.animatedScroll;
        }
        get progress() {
            return this.limit === 0 ? 1 : this.scroll / this.limit;
        }
        get isScrolling() {
            return this._isScrolling;
        }
        set isScrolling(n) {
            this._isScrolling !== n && ((this._isScrolling = n), this.updateClassName());
        }
        get isStopped() {
            return this._isStopped;
        }
        set isStopped(n) {
            this._isStopped !== n && ((this._isStopped = n), this.updateClassName());
        }
        get isLocked() {
            return this._isLocked;
        }
        set isLocked(n) {
            this._isLocked !== n && ((this._isLocked = n), this.updateClassName());
        }
        get isSmooth() {
            return this.isScrolling === 'smooth';
        }
        get className() {
            let n = 'lenis';
            return (
                this.options.autoToggle && (n += ' lenis-autoToggle'),
                this.isStopped && (n += ' lenis-stopped'),
                this.isLocked && (n += ' lenis-locked'),
                this.isScrolling && (n += ' lenis-scrolling'),
                this.isScrolling === 'smooth' && (n += ' lenis-smooth'),
                n
            );
        }
        updateClassName() {
            (this.cleanUpClassName(),
                (this.rootElement.className = `${this.rootElement.className} ${this.className}`.trim()));
        }
        cleanUpClassName() {
            this.rootElement.className = this.rootElement.className.replace(/lenis(-\w+)?/g, '').trim();
        }
    };
/*!
 * SplitText 3.13.0
 * https://gsap.com
 *
 * @license Copyright 2025, GreenSock. All rights reserved. Subject to the terms at https://gsap.com/standard-license.
 * @author: Jack Doyle
 */ let Br,
    fr,
    io,
    cc = () => io || Fo.register(window.gsap),
    xa = typeof Intl < 'u' ? new Intl.Segmenter() : 0,
    an = (n) => (typeof n == 'string' ? an(document.querySelectorAll(n)) : 'length' in n ? Array.from(n) : [n]),
    Ta = (n) => an(n).filter((t) => t instanceof HTMLElement),
    ro = [],
    On = function () {},
    fc = /\s+/g,
    Ea = new RegExp(
        '\\p{RI}\\p{RI}|\\p{Emoji}(\\p{EMod}|\\u{FE0F}\\u{20E3}?|[\\u{E0020}-\\u{E007E}]+\\u{E007F})?(\\u{200D}\\p{Emoji}(\\p{EMod}|\\u{FE0F}\\u{20E3}?|[\\u{E0020}-\\u{E007E}]+\\u{E007F})?)*|.',
        'gu',
    ),
    Ca = {left: 0, top: 0, width: 0, height: 0},
    ka = (n, t) => {
        if (t) {
            let e = new Set(n.join('').match(t) || ro),
                i = n.length,
                r,
                s,
                o,
                a;
            if (e.size)
                for (; --i > -1; ) {
                    s = n[i];
                    for (o of e)
                        if (o.startsWith(s) && o.length > s.length) {
                            for (r = 0, a = s; o.startsWith((a += n[i + ++r])) && a.length < o.length; );
                            if (r && a.length === o.length) {
                                ((n[i] = o), n.splice(i + 1, r));
                                break;
                            }
                        }
                }
        }
        return n;
    },
    Pa = (n) => window.getComputedStyle(n).display === 'inline' && (n.style.display = 'inline-block'),
    dr = (n, t, e) => t.insertBefore(typeof n == 'string' ? document.createTextNode(n) : n, e),
    so = (n, t, e) => {
        let i = t[n + 'sClass'] || '',
            {tag: r = 'div', aria: s = 'auto', propIndex: o = !1} = t,
            a = n === 'line' ? 'block' : 'inline-block',
            l = i.indexOf('++') > -1,
            u = (h) => {
                let f = document.createElement(r),
                    d = e.length + 1;
                return (
                    i && (f.className = i + (l ? ' ' + i + d : '')),
                    o && f.style.setProperty('--' + n, d + ''),
                    s !== 'none' && f.setAttribute('aria-hidden', 'true'),
                    r !== 'span' && ((f.style.position = 'relative'), (f.style.display = a)),
                    (f.textContent = h),
                    e.push(f),
                    f
                );
            };
        return (l && (i = i.replace('++', '')), (u.collection = e), u);
    },
    dc = (n, t, e, i) => {
        let r = so('line', e, i),
            s = window.getComputedStyle(n).textAlign || 'left';
        return (o, a) => {
            let l = r('');
            for (l.style.textAlign = s, n.insertBefore(l, t[o]); o < a; o++) l.appendChild(t[o]);
            l.normalize();
        };
    },
    uu = (n, t, e, i, r, s, o, a, l, u) => {
        var h;
        let f = Array.from(n.childNodes),
            d = 0,
            {wordDelimiter: c, reduceWhiteSpace: _ = !0, prepareText: p} = t,
            m = n.getBoundingClientRect(),
            w = m,
            b = !_ && window.getComputedStyle(n).whiteSpace.substring(0, 3) === 'pre',
            E = 0,
            v = e.collection,
            y,
            T,
            x,
            C,
            k,
            P,
            z,
            O,
            D,
            I,
            W,
            B,
            R,
            H,
            X,
            g,
            K,
            ot;
        for (
            typeof c == 'object' ? ((x = c.delimiter || c), (T = c.replaceWith || '')) : (T = c === '' ? '' : c || ' '),
                y = T !== ' ';
            d < f.length;
            d++
        )
            if (((C = f[d]), C.nodeType === 3)) {
                for (
                    X = C.textContent || '',
                        _
                            ? (X = X.replace(fc, ' '))
                            : b &&
                              (X = X.replace(
                                  /\n/g,
                                  T +
                                      `
`,
                              )),
                        p && (X = p(X, n)),
                        C.textContent = X,
                        k = T || x ? X.split(x || T) : X.match(a) || ro,
                        K = k[k.length - 1],
                        O = y ? K.slice(-1) === ' ' : !K,
                        K || k.pop(),
                        w = m,
                        z = y ? k[0].charAt(0) === ' ' : !k[0],
                        z && dr(' ', n, C),
                        k[0] || k.shift(),
                        ka(k, l),
                        (s && u) || (C.textContent = ''),
                        D = 1;
                    D <= k.length;
                    D++
                )
                    if (
                        ((g = k[D - 1]),
                        !_ &&
                            b &&
                            g.charAt(0) ===
                                `
` &&
                            ((h = C.previousSibling) == null || h.remove(),
                            dr(document.createElement('br'), n, C),
                            (g = g.slice(1))),
                        !_ && g === '')
                    )
                        dr(T, n, C);
                    else if (g === ' ') n.insertBefore(document.createTextNode(' '), C);
                    else {
                        if (
                            (y && g.charAt(0) === ' ' && dr(' ', n, C),
                            E && D === 1 && !z && v.indexOf(E.parentNode) > -1
                                ? ((P = v[v.length - 1]), P.appendChild(document.createTextNode(i ? '' : g)))
                                : ((P = e(i ? '' : g)),
                                  dr(P, n, C),
                                  E && D === 1 && !z && P.insertBefore(E, P.firstChild)),
                            i)
                        )
                            for (
                                W = xa
                                    ? ka(
                                          [...xa.segment(g)].map((kt) => kt.segment),
                                          l,
                                      )
                                    : g.match(a) || ro,
                                    ot = 0;
                                ot < W.length;
                                ot++
                            )
                                P.appendChild(W[ot] === ' ' ? document.createTextNode(' ') : i(W[ot]));
                        if (s && u) {
                            if (
                                ((X = C.textContent = X.substring(g.length + 1, X.length)),
                                (I = P.getBoundingClientRect()),
                                I.top > w.top && I.left <= w.left)
                            ) {
                                for (B = n.cloneNode(), R = n.childNodes[0]; R && R !== P; )
                                    ((H = R), (R = R.nextSibling), B.appendChild(H));
                                (n.parentNode.insertBefore(B, n), r && Pa(B));
                            }
                            w = I;
                        }
                        (D < k.length || O) && dr(D >= k.length ? ' ' : y && g.slice(-1) === ' ' ? ' ' + T : T, n, C);
                    }
                (n.removeChild(C), (E = 0));
            } else
                C.nodeType === 1 &&
                    (o && o.indexOf(C) > -1
                        ? (v.indexOf(C.previousSibling) > -1 && v[v.length - 1].appendChild(C), (E = C))
                        : (uu(C, t, e, i, r, s, o, a, l, !0), (E = 0)),
                    r && Pa(C));
    };
const hu = class cu {
    constructor(t, e) {
        ((this.isSplit = !1),
            cc(),
            (this.elements = Ta(t)),
            (this.chars = []),
            (this.words = []),
            (this.lines = []),
            (this.masks = []),
            (this.vars = e),
            (this._split = () => this.isSplit && this.split(this.vars)));
        let i = [],
            r,
            s = () => {
                let o = i.length,
                    a;
                for (; o--; ) {
                    a = i[o];
                    let l = a.element.offsetWidth;
                    if (l !== a.width) {
                        ((a.width = l), this._split());
                        return;
                    }
                }
            };
        ((this._data = {
            orig: i,
            obs:
                typeof ResizeObserver < 'u' &&
                new ResizeObserver(() => {
                    (clearTimeout(r), (r = setTimeout(s, 200)));
                }),
        }),
            On(this),
            this.split(e));
    }
    split(t) {
        (this.isSplit && this.revert(), (this.vars = t = t || this.vars || {}));
        let {
                type: e = 'chars,words,lines',
                aria: i = 'auto',
                deepSlice: r = !0,
                smartWrap: s,
                onSplit: o,
                autoSplit: a = !1,
                specialChars: l,
                mask: u,
            } = this.vars,
            h = e.indexOf('lines') > -1,
            f = e.indexOf('chars') > -1,
            d = e.indexOf('words') > -1,
            c = f && !d && !h,
            _ = l && ('push' in l ? new RegExp('(?:' + l.join('|') + ')', 'gu') : l),
            p = _ ? new RegExp(_.source + '|' + Ea.source, 'gu') : Ea,
            m = !!t.ignore && Ta(t.ignore),
            {orig: w, animTime: b, obs: E} = this._data,
            v;
        return (
            (f || d || h) &&
                (this.elements.forEach((y, T) => {
                    ((w[T] = {
                        element: y,
                        html: y.innerHTML,
                        ariaL: y.getAttribute('aria-label'),
                        ariaH: y.getAttribute('aria-hidden'),
                    }),
                        i === 'auto'
                            ? y.setAttribute('aria-label', (y.textContent || '').trim())
                            : i === 'hidden' && y.setAttribute('aria-hidden', 'true'));
                    let x = [],
                        C = [],
                        k = [],
                        P = f ? so('char', t, x) : null,
                        z = so('word', t, C),
                        O,
                        D,
                        I,
                        W;
                    if ((uu(y, t, z, P, c, r && (h || c), m, p, _, !1), h)) {
                        let B = an(y.childNodes),
                            R = dc(y, B, t, k),
                            H,
                            X = [],
                            g = 0,
                            K = B.map((kt) => (kt.nodeType === 1 ? kt.getBoundingClientRect() : Ca)),
                            ot = Ca;
                        for (O = 0; O < B.length; O++)
                            ((H = B[O]),
                                H.nodeType === 1 &&
                                    (H.nodeName === 'BR'
                                        ? (X.push(H), R(g, O + 1), (g = O + 1), (ot = K[g]))
                                        : (O && K[O].top > ot.top && K[O].left <= ot.left && (R(g, O), (g = O)),
                                          (ot = K[O]))));
                        (g < O && R(g, O),
                            X.forEach((kt) => {
                                var lt;
                                return (lt = kt.parentNode) == null ? void 0 : lt.removeChild(kt);
                            }));
                    }
                    if (!d) {
                        for (O = 0; O < C.length; O++)
                            if (((D = C[O]), f || !D.nextSibling || D.nextSibling.nodeType !== 3))
                                if (s && !h) {
                                    for (
                                        I = document.createElement('span'), I.style.whiteSpace = 'nowrap';
                                        D.firstChild;

                                    )
                                        I.appendChild(D.firstChild);
                                    D.replaceWith(I);
                                } else D.replaceWith(...D.childNodes);
                            else
                                ((W = D.nextSibling),
                                    W &&
                                        W.nodeType === 3 &&
                                        ((W.textContent = (D.textContent || '') + (W.textContent || '')), D.remove()));
                        ((C.length = 0), y.normalize());
                    }
                    (this.lines.push(...k), this.words.push(...C), this.chars.push(...x));
                }),
                u &&
                    this[u] &&
                    this.masks.push(
                        ...this[u].map((y) => {
                            let T = y.cloneNode();
                            return (
                                y.replaceWith(T),
                                T.appendChild(y),
                                y.className && (T.className = y.className.replace(/(\b\w+\b)/g, '$1-mask')),
                                (T.style.overflow = 'clip'),
                                T
                            );
                        }),
                    )),
            (this.isSplit = !0),
            fr &&
                (a
                    ? fr.addEventListener('loadingdone', this._split)
                    : fr.status === 'loading' && console.warn('SplitText called before fonts loaded')),
            (v = o && o(this)) && v.totalTime && (this._data.anim = b ? v.totalTime(b) : v),
            h &&
                a &&
                this.elements.forEach((y, T) => {
                    ((w[T].width = y.offsetWidth), E && E.observe(y));
                }),
            this
        );
    }
    revert() {
        var t, e;
        let {orig: i, anim: r, obs: s} = this._data;
        return (
            s && s.disconnect(),
            i.forEach(({element: o, html: a, ariaL: l, ariaH: u}) => {
                ((o.innerHTML = a),
                    l ? o.setAttribute('aria-label', l) : o.removeAttribute('aria-label'),
                    u ? o.setAttribute('aria-hidden', u) : o.removeAttribute('aria-hidden'));
            }),
            (this.chars.length = this.words.length = this.lines.length = i.length = this.masks.length = 0),
            (this.isSplit = !1),
            fr?.removeEventListener('loadingdone', this._split),
            r && ((this._data.animTime = r.totalTime()), r.revert()),
            (e = (t = this.vars).onRevert) == null || e.call(t, this),
            this
        );
    }
    static create(t, e) {
        return new cu(t, e);
    }
    static register(t) {
        ((Br = Br || t || window.gsap),
            Br && ((an = Br.utils.toArray), (On = Br.core.context || On)),
            !io && window.innerWidth > 0 && ((fr = document.fonts), (io = !0)));
    }
};
hu.version = '3.13.0';
let Fo = hu;
it.registerPlugin(L);
const Vs = (n, t = {}) => {
        const e = {
                duration: 0.5,
                stagger: {amount: n instanceof HTMLElement && n?.innerText?.length < 8 ? 0.2 : 0.5},
                ease: 'power2.in',
                aria: n instanceof Element && n.tagName.match(/h[1-6]/i) ? 'auto' : 'none',
                ...t,
            },
            i = it.timeline(),
            r = Fo.create(n, {type: 'chars', tag: 'span', aria: e.aria}),
            s = n instanceof Element && n.querySelector('.decoration');
        return (
            s && i.from(s, {opacity: 0, duration: e.duration}, 0),
            i.fromTo(r.chars, {opacity: 0}, {opacity: 1, duration: e.duration, stagger: e.stagger, ease: e.ease}, 0),
            i
        );
    },
    Oa = (n, t = {}, e = {}) => L.create({trigger: n, animation: Vs(n, t), once: !0, ...e}),
    pc = (n, t = {}) => {
        const e = {aria: n instanceof Element && n.tagName.match(/h[1-6]/i) ? 'auto' : 'none', ...t},
            i = it.timeline(),
            r = Fo.create(n, {type: 'words', tag: 'span', aria: e.aria}),
            s = n instanceof Element && n.querySelector('.marker');
        return (
            s &&
                (i.set(s, {willChange: 'transform'}),
                i.from(s, {scale: 0, rotation: 360, duration: 1}, 0.3),
                i.set(s, {willChange: 'auto'})),
            i.from(n, {opacity: 0, duration: 0.1}, 0),
            i.fromTo(r.words, {opacity: 0}, {opacity: 1, duration: 0.5, stagger: {amount: 0.5}, ease: 'power2.in'}, 0),
            i
        );
    },
    _c = (n, t = {}, e = {}) => L.create({trigger: n, animation: pc(n, t), once: !0, ...e}),
    zo = (n, t = {}) => {
        const e = {from: 0, to: 1, duration: 1, stagger: 0.1, ...t},
            i = it.timeline();
        return (i.fromTo(n, {opacity: e.from}, {opacity: e.to, duration: e.duration, stagger: e.stagger}), i);
    },
    Aa = (n, t = {}) => L.create({trigger: n, animation: zo(n, t), once: !0}),
    Ci = (n, t = {}, e = {}) => (
        it.set(n, {opacity: 0}),
        L.refresh(),
        L.batch(n, {onEnter: (i) => zo(i, t), once: !0, ...e})
    ),
    no = (n, t = {}) => {
        const e = {
                from: 0,
                fromX: void 0,
                fromY: void 0,
                fromOpacity: 1,
                to: 1,
                toX: void 0,
                toY: void 0,
                toOpacity: 1,
                duration: 2,
                stagger: 0.1,
                ease: 'expo.out',
                ...t,
            },
            i = it.timeline();
        return (
            i.fromTo(
                n,
                {scaleX: e.fromX ?? e.from, scaleY: e.fromY ?? e.from, opacity: e.fromOpacity},
                {
                    scaleX: e.toX ?? e.to,
                    scaleY: e.toY ?? e.to,
                    opacity: e.toOpacity,
                    duration: e.duration,
                    stagger: e.stagger,
                    ease: e.ease,
                },
            ),
            i
        );
    },
    Rs = (n, t = {}, e = {}) => L.create({trigger: n, animation: no(n, t), once: !0, ...e}),
    gc = (n, t = {}) => {
        const e = {
                fromX: '0%',
                toX: '0%',
                fromY: '30%',
                toY: '-30%',
                fromScale: 1,
                toScale: 1,
                opacityDuration: 0,
                scaleDuration: 1,
                ease: 'none',
                ...t,
            },
            i = it.timeline();
        return (
            i.set(n, {willChange: 'transform'}),
            e.opacityDuration && i.fromTo(n, {opacity: 0}, {opacity: 1, duration: e.opacityDuration, ease: e.ease}, 0),
            e.fromScale !== e.toScale &&
                e.scaleDuration &&
                i.fromTo(n, {scale: e.fromScale}, {scale: e.toScale, duration: e.scaleDuration, ease: e.ease}, 0),
            i.fromTo(n, {y: e.fromY, x: e.fromX}, {y: e.toY, x: e.toX, duration: 1, ease: e.ease}, 0),
            i.set(n, {willChange: 'auto'}),
            i
        );
    },
    sr = (n, t = {}, e = {}) =>
        L.create({trigger: n, animation: gc(n, t), start: 'top bottom', end: 'bottom top', scrub: 1, ...e});
it.registerPlugin(L);
class mc extends oe {
    constructor() {
        (super(...arguments), this.initLenis(), this.bindScrollToElements());
    }
    async onEnter() {
        (await document.fonts.ready, this.handleSharedMagic());
    }
    async onComplete() {}
    async onLeave() {
        this.scrollEnable();
    }
    async onRefresh() {
        (this.flushLenis(), L.clearMatchMedia(), L.killAll(), L.clearScrollMemory());
    }
    bindScrollToElements() {
        document.body.addEventListener('click', (t) => {
            for (let e = t.target; e && e !== document.body; e = e.parentNode)
                if (e.dataset.scrollTo) {
                    const i = e.dataset.scrollToOptions ? JSON.parse(e.dataset.scrollToOptions) : {};
                    if (parseInt(e.dataset.scrollTo))
                        (t.stopPropagation(),
                            t.preventDefault(),
                            this.flushLenis(),
                            window.scrollTo({top: e.dataset.scrollTo, behavior: 'smooth', ...i}));
                    else {
                        const r = document.querySelector(e.dataset.scrollTo);
                        r &&
                            (t.stopPropagation(),
                            t.preventDefault(),
                            this.flushLenis(),
                            r.scrollIntoView({behavior: 'smooth', ...i}));
                    }
                }
        });
    }
    initLenis() {
        L.isTouch ||
            ((this.lenis = new hc({duration: 1.5})),
            this.lenis.on('scroll', L.update),
            it.ticker.add((t) => this.lenis.raf(t * 1e3)),
            it.ticker.lagSmoothing(0));
    }
    flushLenis() {
        this.lenis && (this.lenis.stop(), this.lenis.start());
    }
    scrollEnable() {
        (this.lenis && this.lenis.start(), document.documentElement.classList.remove('no-scroll'));
    }
    scrollDisable() {
        (this.lenis && this.lenis.stop(), document.documentElement.classList.add('no-scroll'));
    }
    loadLazyImages() {
        this.app.queryAll('img[loading=lazy]').forEach((t) => t.setAttribute('loading', 'eager'));
    }
    handleSharedMagic() {
        this.app.queryAll('[data-magic]').forEach((t) => {
            const e = t.dataset.magic;
            switch ((L.refresh(!0), e)) {
                case 'caption':
                    Oa(t);
                    break;
                case 'header':
                    Oa(t?.firstElementChild || t);
                    break;
                case 'text':
                    _c(t);
                    break;
                case 'show':
                    Aa(t);
                    break;
                case 'bg':
                    Rs(t.children, {trigger: t.parentNode, from: 1.15, fromOpacity: 0, duration: 3});
                    break;
                case 'overlay':
                    Aa(t.children);
                    break;
                case 'demo':
                    Rs(t, {from: 0.95, fromOpacity: 1});
                    break;
                case 'divider':
                    Rs(t, {fromX: 0, fromY: 1, toX: 1, toY: 1, duration: 4});
                    break;
                case 'figure':
                    Rs(t, {from: 0.7, fromOpacity: 0, duration: 3});
                    break;
                case 'items':
                    Ci(t.children, {stagger: 0.1});
                    break;
                case 'entries':
                    Ci(t.querySelectorAll('.PostEntry'), {stagger: 0.15});
                    break;
                case 'buttons':
                    Ci(t.children, {stagger: 0.3});
                    break;
                case 'form':
                    Ci(t.querySelectorAll('.group, .terms, .submit, .notice'), {stagger: 0.1});
                    break;
            }
        });
    }
}
ae.define('Layout', mc);
class yc extends oe {
    constructor() {
        (super(...arguments), (this.hideTl = this.tlHide()));
    }
    async onEnter() {
        (await new Promise((t) => {
            'requestIdleCallback' in window ? requestIdleCallback(t) : requestAnimationFrame(t);
        }),
            this.hideTl.play(0));
    }
    tlHide() {
        const t = it.timeline({paused: !0});
        return (
            t.set(this.el, {pointerEvents: 'none'}, 0),
            t.to(this.el, {opacity: 0, duration: 0.4}, 0),
            t.set(this.el, {display: 'none'}),
            t
        );
    }
}
ae.define('Loader', yc, '.Loader');
class vc extends oe {
    toggleBtn;
    strip;
    navs;
    nav;
    link;
    opened;
    constructor(...t) {
        (super(...t),
            (this.toggleBtn = this.el.querySelector('.toggle')),
            (this.strip = this.el.querySelector('.strip')),
            (this.navs = this.el.querySelector('.navs')),
            (this.nav = this.el.querySelectorAll('.nav')),
            (this.link = this.el.querySelectorAll('.link')),
            (this.opened = !1),
            this.bindToggle(),
            this.magicInverse());
    }
    bindToggle() {
        (this.toggleBtn?.addEventListener('click', () => {
            this.toggle();
        }),
            this.strip?.addEventListener('mouseleave', () => {
                this.collapse();
            }),
            this.navs?.addEventListener('mouseenter', () => {
                this.expand();
            }),
            this.navs?.addEventListener('mouseleave', () => {
                this.collapse();
            }),
            this.nav.forEach((t) => {
                t.querySelector('.nav__toggle')?.addEventListener('click', () => {
                    t.classList.toggle('-active');
                });
            }),
            this.link.forEach((t) => {
                t.querySelector('.chevron') &&
                    (t.addEventListener('click', (i) => {
                        (i.preventDefault(), i.stopPropagation(), this.expand());
                    }),
                    t.addEventListener('mouseenter', () => {
                        this.expand();
                    }));
            }));
    }
    toggle() {
        this.opened ? this.hide() : this.show();
    }
    show() {
        ((this.opened = !0), this.el.classList.add('-open'), document.documentElement.classList.add('no-scroll'));
    }
    hide() {
        ((this.opened = !1), this.el.classList.remove('-open'), document.documentElement.classList.remove('no-scroll'));
    }
    expand() {
        (this.el.classList.add('-expand'), document.documentElement.classList.add('no-scroll'));
    }
    collapse() {
        (this.el.classList.remove('-expand'), document.documentElement.classList.remove('no-scroll'));
    }
    magicInverse() {
        document.querySelectorAll('[data-navbar-inverse]').forEach((t) => {
            L.create({
                trigger: t,
                start: 'top top+=50px',
                end: 'bottom top+=70px',
                toggleClass: {targets: this.el, className: '-inverse'},
                refreshPriority: -99999,
            });
        });
    }
}
ae.define('Navbar', vc, '.Navbar');
class wc extends oe {
    content;
    bg;
    mm;
    constructor(...t) {
        (super(...t),
            (this.bg = this.el.querySelector('.bg')),
            (this.content = this.el.querySelector('.content')),
            (this.mm = it.matchMedia()),
            this.magicParallax());
    }
    async onDestroy() {
        this.mm.kill();
    }
    magicParallax() {
        this.mm.add('(min-width: 768px)', () => {
            (sr(
                this.bg,
                {fromX: '-10%', toX: '10%', fromY: 0, toY: 0},
                {trigger: this.el, start: 'top bottom', end: 'bottom bottom', scrub: 7},
            ),
                sr(
                    this.content,
                    {fromY: '-30%', toY: '0%'},
                    {trigger: this.el, start: 'top bottom', end: 'bottom bottom', scrub: !0},
                ));
        });
    }
}
ae.define('Footer', wc, '.Footer');
class Sc extends oe {
    constructor() {
        (super(...arguments),
            (this.caption = this.el.querySelector('.caption')),
            (this.header = this.el.querySelector('.header')),
            (this.text = this.el.querySelector('.text')),
            (this.demo = this.el.querySelector('.demo')),
            (this.actions = this.el.querySelectorAll('.actions')),
            (this.action = this.el.querySelectorAll('.action .CtaButton')),
            (this.bgVideo = this.el.querySelector('.bottom .bg video')),
            (this.mm = it.matchMedia()));
    }
    async onInit() {
        (this.magicScroll(), this.handleEnter());
    }
    async onEnter() {
        this.enterTl && this.enterTl.play(0);
    }
    async onDestroy() {
        this.mm.kill();
    }
    handleEnter() {
        this.enterTl = this.tlEnter();
    }
    tlEnter() {
        const t = it.timeline();
        return (
            t.add(Vs(this.caption), 0),
            t.add(Vs(this.header.firstElementChild), 0.1),
            t.add(Vs(this.text.firstElementChild), 0.4),
            t.add(no(this.demo, {from: 0.8, fromOpacity: 1}), 0),
            t.add(no(this.bgVideo, {from: 0.5, fromOpacity: 1, duration: 4}), 0),
            t.add(zo(this.action), 0.6),
            t
        );
    }
    magicScroll() {
        (this.mm.add('(max-width: 767px)', () => {
            L.create({trigger: this.el, animation: this.tlScroll(!0), scrub: !0, start: 'top top', end: 'bottom top'});
        }),
            this.mm.add('(min-width: 768px)', () => {
                L.create({
                    trigger: this.el,
                    animation: this.tlScroll(),
                    scrub: !0,
                    start: 'top top',
                    end: 'bottom top',
                });
            }));
    }
    tlScroll(t = !1) {
        const e = it.timeline();
        return (
            e.to(this.actions, {opacity: 0, duration: 0.15}),
            e.to(
                [this.caption, this.header, this.text],
                {opacity: 0, duration: t ? 0.2 : 0.15, stagger: {each: t ? 0.1 : 0.05, from: 'end'}},
                0.05,
            ),
            t || e.to(this.el, {autoAlpha: 0, duration: 0.3}),
            e.add(() => {}, 1),
            e
        );
    }
}
ae.define('HeroSection', Sc, '.HeroSection');
class bc extends oe {
    bg;
    top;
    topSection;
    bottom;
    item;
    mm;
    constructor(...t) {
        (super(...t),
            (this.bg = this.el.querySelector('.bg')),
            (this.top = this.el.querySelector('.top')),
            (this.topSection = this.el.querySelectorAll('.top .section')),
            (this.bottom = this.el.querySelector('.bottom')),
            (this.item = this.el.querySelectorAll('.item')),
            (this.mm = it.matchMedia()),
            this.magicScrollBg(),
            this.magicScrollTop(),
            this.magicScrollBottom());
    }
    async onDestroy() {
        this.mm && this.mm.kill();
    }
    magicScrollBg() {
        this.mm.add('(min-width: 768px', () => {
            const t = it.timeline({
                scrollTrigger: {trigger: this.el, start: 'top top', end: 'bottom bottom', scrub: !0},
            });
            (t.fromTo(this.bg, {autoAlpha: 0}, {autoAlpha: 0.5, ease: 'none', duration: 0.3}),
                this.bg?.firstElementChild &&
                    t.fromTo(this.bg.firstElementChild, {scale: 1}, {scale: 0.65, ease: 'none', duration: 1}, 0));
        });
    }
    magicScrollTop() {
        this.mm.add('(min-width: 768px', () => {
            const t = it.timeline({
                scrollTrigger: {trigger: this.top, scrub: !0, start: 'top top', end: 'bottom bottom'},
                ease: 'none',
            });
            (t.set(this.topSection, {willChange: 'transform'}),
                t.fromTo(this.topSection[0], {autoAlpha: 0}, {autoAlpha: 1, duration: 0.2}),
                t.to(this.topSection[0], {autoAlpha: 0, scale: 0.95, duration: 0.3}, '+=0.1'),
                t.fromTo(
                    this.topSection[1],
                    {autoAlpha: 0, scale: 1.05},
                    {autoAlpha: 1, scale: 1, duration: 0.2},
                    '-=0.1',
                ),
                t.to(this.topSection[1], {autoAlpha: 0, scale: 0.95, duration: 0.3}, '+=0.1'),
                t.set(this.topSection, {willChange: 'auto'}));
        });
    }
    magicScrollBottom() {
        this.mm.add('(min-width: 768px', () => {
            const t = it.timeline({
                scrollTrigger: {trigger: this.bottom, scrub: !0, start: 'top top', end: 'bottom bottom'},
            });
            (t.to(this.item, {x: '0rem', duration: 1, ease: 'none'}),
                this.item.forEach((e, i) => {
                    const r = e.querySelector('.item__box'),
                        s = e.querySelector('.item__logo');
                    (t.to(r, {autoAlpha: 0, duration: 0.2, ease: 'none'}, 0.6),
                        i > 2 && t.to(e, {autoAlpha: 0, duration: 0.3, ease: 'none'}, 0.7),
                        s && t.fromTo(s, {autoAlpha: 0}, {autoAlpha: 1, duration: 0.2, ease: 'none'}, 0.7));
                }));
        });
    }
}
ae.define('ShowCaseSection', bc, '.ShowCaseSection');
function ps() {
    return (
        (ps =
            Object.assign ||
            function (n) {
                for (var t = 1; t < arguments.length; t++) {
                    var e = arguments[t];
                    for (var i in e) Object.prototype.hasOwnProperty.call(e, i) && (n[i] = e[i]);
                }
                return n;
            }),
        ps.apply(this, arguments)
    );
}
function fu(n, t) {
    ((n.prototype = Object.create(t.prototype)), (n.prototype.constructor = n), oo(n, t));
}
function oo(n, t) {
    return (
        (oo =
            Object.setPrototypeOf ||
            function (i, r) {
                return ((i.__proto__ = r), i);
            }),
        oo(n, t)
    );
}
var du = (function () {
        function n() {
            this.events = {};
        }
        var t = n.prototype;
        return (
            (t.on = function (i, r) {
                (this.events[i] instanceof Array || (this.events[i] = []), this.events[i].push(r));
            }),
            (t.off = function (i, r) {
                r
                    ? (this.events[i] = this.events[i].filter(function (s) {
                          return s !== r;
                      }))
                    : (this.events[i] = []);
            }),
            (t.trigger = function (i) {
                var r = arguments,
                    s = this;
                this.events[i] &&
                    this.events[i].forEach(function (o) {
                        return o.call.apply(o, [s, s].concat([].slice.call(r, 1)));
                    });
            }),
            n
        );
    })(),
    pu = (function (n) {
        fu(t, n);
        function t(i) {
            var r;
            return (
                (r = n.call(this) || this),
                (r.options = ps({}, t.defaultOptions, i)),
                (r.container =
                    typeof r.options.container == 'string'
                        ? document.querySelector(r.options.container)
                        : r.options.container),
                (r.wrapper =
                    typeof r.options.wrapper == 'string'
                        ? r.container.querySelector(r.options.wrapper)
                        : r.options.wrapper || r.options.container),
                (r.item = []),
                r.refresh(!1),
                r.options.autoUpdate ? r.bindResizeObserver() : r.update(),
                r
            );
        }
        var e = t.prototype;
        return (
            (e.bindResizeObserver = function () {
                var r = this;
                ((this.resizeObserver = new ResizeObserver(function () {
                    r.update();
                })),
                    this.resizeObserver.observe(this.container));
            }),
            (e.addClones = function (r, s) {
                var o;
                s === void 0 && (s = 0);
                for (var a = [], l = 0; l < r; l++) {
                    var u = this.item[(s + l) % this.item.length].cloneNode(!0);
                    (u.classList.add(this.options.cloneClassName), a.push(u));
                }
                (o = this.wrapper).append.apply(o, a);
            }),
            (e.removeClones = function (r) {
                r === void 0 && (r = 0);
                var s = Array.from(this.wrapper.getElementsByClassName(this.options.cloneClassName));
                s.slice(-r).forEach(function (o) {
                    return o.remove();
                });
            }),
            (e.setClonesCount = function (r) {
                this.clonesCount !== r &&
                    (this.clonesCount < r && this.addClones(r - this.clonesCount, this.clonesCount),
                    this.clonesCount > r && this.removeClones(this.clonesCount - r),
                    (this.clonesCount = r));
            }),
            (e.getCalcData = function () {
                var r = {
                    clonesCount: 0,
                    clonesWidth: 0,
                    containerWidth: this.container.offsetWidth,
                    fullWidth: 0,
                    itemWidth: [],
                    itemsWidth: 0,
                    lastIndex: 0,
                };
                this.item.map(function (a) {
                    var l = window.getComputedStyle(a),
                        u = a.offsetWidth + parseInt(l.marginLeft) + parseInt(l.marginRight);
                    (r.itemWidth.push(u), (r.itemsWidth += u));
                });
                for (
                    var s = r.itemWidth.length,
                        o = this.options.clonesOverflow ? r.containerWidth : r.containerWidth - r.itemsWidth;
                    o > r.clonesWidth ||
                    r.clonesCount < this.options.clonesMin ||
                    (this.options.clonesFinish && r.clonesCount % s > 0);

                )
                    ((r.lastIndex = r.clonesCount % s), (r.clonesWidth += r.itemWidth[r.lastIndex]), r.clonesCount++);
                return ((r.fullWidth = r.clonesWidth + r.itemsWidth), r);
            }),
            (e.update = function () {
                ((this.calcData = this.getCalcData()),
                    this.setClonesCount(this.calcData.clonesCount),
                    this.trigger('update', this.calcData));
            }),
            (e.refresh = function (r) {
                (r === void 0 && (r = !0),
                    this.removeClones(),
                    (this.item = Array.from(this.container.querySelectorAll(this.options.itemSelector))),
                    (this.calcData = {}),
                    (this.clonesCount = 0),
                    this.trigger('refresh'),
                    r && this.update());
            }),
            (e.destroy = function (r) {
                (r === void 0 && (r = !1),
                    r && this.removeClones(),
                    this.resizeObserver && this.resizeObserver.disconnect(),
                    this.trigger('destroy'));
            }),
            t
        );
    })(du);
pu.defaultOptions = {
    container: null,
    wrapper: null,
    itemSelector: null,
    cloneClassName: '-clone',
    autoUpdate: !0,
    clonesOverflow: !1,
    clonesFinish: !1,
    clonesMin: 0,
};
var gs = (function (n) {
    fu(t, n);
    function t(i) {
        var r;
        return (
            (r = n.call(this) || this),
            (r.options = ps({}, t.defaultOptions, i)),
            (r.gsap = t.gsap || window.gsap),
            (r.paused = r.options.paused),
            r.createFiller(),
            r.createTimeline(),
            r.options.autoStop && r.bindIntersectionObserver(),
            r.options.plugins && r.initPlugins(),
            r
        );
    }
    ((t.registerGSAP = function (r) {
        t.gsap = r;
    }),
        (t.use = function () {
            [].slice.call(arguments).forEach(function (r) {
                var s = r.pluginName;
                if (typeof s != 'string') throw new TypeError('Invalid plugin. Name is required.');
                t.plugins[s] = r;
            });
        }));
    var e = t.prototype;
    return (
        (e.createFiller = function () {
            var r = this;
            ((this.filler = new pu(this.options)),
                this.filler.on('update', function (s, o) {
                    (r.invalidate(), r.trigger('update', o));
                }),
                this.filler.on('refresh', function () {
                    r.trigger('refresh');
                }));
        }),
        (e.createTimeline = function () {
            var r = this;
            return (
                (this.tl = new this.gsap.timeline({
                    paused: this.options.paused,
                    reversed: this.options.reversed,
                    repeat: -1,
                    yoyo: !this.options.loop,
                    onReverseComplete: function () {
                        this.progress(1);
                    },
                })),
                this.gsap.set(this.filler.container, {overflow: 'hidden'}),
                this.tl.fromTo(
                    this.filler.wrapper,
                    {
                        x: function () {
                            return r.options.clonesOverflow
                                ? -r.filler.calcData.itemsWidth
                                : -(r.filler.calcData.fullWidth - r.filler.calcData.containerWidth);
                        },
                    },
                    {x: 0, duration: this.options.speed, ease: this.options.ease},
                ),
                this.tl.seek(this.options.seek),
                this.tl
            );
        }),
        (e.bindIntersectionObserver = function () {
            var r = this;
            ((this.intersectionObserver = new IntersectionObserver(function (s) {
                s[0].isIntersecting ? r.resume() : r.pause();
            })),
                this.intersectionObserver.observe(this.filler.container));
        }),
        (e.initPlugins = function () {
            this.plugin = {};
            for (var r = 0, s = Object.entries(this.options.plugins); r < s.length; r++) {
                var o = s[r],
                    a = o[0],
                    l = o[1],
                    u = t.plugins[a];
                u
                    ? (this.plugin[a] = new u(this, l))
                    : console.error('Plugin ' + a + ' not found. Make sure you register it with Reeller.use()');
            }
        }),
        (e.destroyPlugins = function () {
            for (var r = 0, s = Object.values(this.plugin); r < s.length; r++) {
                var o = s[r];
                o.destroy && o.destroy();
            }
        }),
        (e.resume = function () {
            (this.gsap.set(this.filler.container, {z: '0'}),
                this.gsap.set(this.filler.wrapper, {willChange: 'transform'}),
                (this.paused = !1),
                this.tl.resume(),
                this.trigger('resume'));
        }),
        (e.reverse = function (r) {
            (r === void 0 && (r = !0), this.tl.reversed(r), this.resume(), this.trigger('reverse', r));
        }),
        (e.pause = function () {
            (this.gsap.set(this.filler.container, {clearProps: 'z'}),
                this.gsap.set(this.filler.wrapper, {willChange: 'auto'}),
                (this.paused = !0),
                this.tl.pause(),
                this.trigger('pause'));
        }),
        (e.invalidate = function () {
            (this.tl.invalidate(), this.trigger('invalidate'));
        }),
        (e.update = function () {
            this.filler.update();
        }),
        (e.refresh = function (r) {
            (r === void 0 && (r = !0), this.filler.refresh(r));
        }),
        (e.destroy = function (r, s) {
            (r === void 0 && (r = !1),
                s === void 0 && (s = !1),
                this.intersectionObserver && this.intersectionObserver.disconnect(),
                this.options.plugins && this.destroyPlugins(),
                this.tl.kill(),
                this.filler.destroy(r),
                s &&
                    (this.gsap.set(this.filler.container, {clearProps: 'overflow'}),
                    this.gsap.set(this.filler.wrapper, {clearProps: 'x,willChange'})),
                this.trigger('destroy'));
        }),
        t
    );
})(du);
gs.defaultOptions = {
    container: null,
    wrapper: null,
    itemSelector: null,
    cloneClassName: '-clone',
    speed: 10,
    ease: 'none',
    initialSeek: 10,
    loop: !0,
    paused: !0,
    reversed: !1,
    autoStop: !0,
    autoUpdate: !0,
    clonesOverflow: !0,
    clonesFinish: !1,
    clonesMin: 0,
    plugins: null,
};
gs.plugins = {};
var No = (function () {
    function n(e, i) {
        ((this.options = ps({}, n.defaultOptions, i)),
            (this.reeller = e),
            (this.gsap = this.reeller.gsap),
            (this.tl = this.reeller.tl),
            this.init());
    }
    var t = n.prototype;
    return (
        (t.getScrollPos = function () {
            return this.options.scrollProxy ? this.options.scrollProxy() : window.scrollY;
        }),
        (t.init = function () {
            var i = this,
                r = this.getScrollPos(),
                s = 1,
                o = !0,
                a = !1;
            ((this.tickerFn = function () {
                var l = i.getScrollPos(),
                    u = l - r;
                if ((u && (a = !0), !!a)) {
                    if (
                        (i.options.bothDirection || (u = Math.abs(u)),
                        i.options.reversed && (u *= -1),
                        i.reeller.paused)
                    ) {
                        ((s = Math.sign(u)),
                            (r = l),
                            o || (i.gsap.killTweensOf(i.tl), (o = !0)),
                            i.tl.timeScale(s * i.options.threshold));
                        return;
                    }
                    if (u) {
                        var h = u * i.options.multiplier,
                            f = h > 0 ? Math.max(i.options.threshold, h) : Math.min(-i.options.threshold, h);
                        ((i.tween = i.gsap.to(i.tl, {
                            timeScale: f,
                            duration: i.options.speed,
                            ease: i.options.ease,
                            overwrite: i.options.overwrite,
                        })),
                            (o = !1));
                    } else if (!o) {
                        var d = i.options.stopOnEnd ? 0 : s * i.options.threshold;
                        (i.gsap.killTweensOf(i.tl),
                            (i.tween = i.gsap.to(i.tl, {
                                timeScale: d,
                                duration: i.options.speed,
                                overwrite: i.options.overwrite,
                                ease: i.options.ease,
                            })),
                            (o = !0));
                    }
                    ((s = Math.sign(u)), (r = l));
                }
            }),
                this.gsap.ticker.add(this.tickerFn));
        }),
        (t.destroy = function () {
            (this.tickerFn && (this.gsap.ticker.remove(this.tickerFn), (this.tickerFn = null)),
                this.tween && this.tween.kill());
        }),
        n
    );
})();
No.pluginName = 'scroller';
No.defaultOptions = {
    speed: 1,
    multiplier: 0.5,
    threshold: 1,
    ease: 'expo.out',
    overwrite: !0,
    bothDirection: !0,
    reversed: !1,
    stopOnEnd: !1,
    scrollProxy: null,
};
gs.registerGSAP(it);
gs.use(No);
class xc extends oe {
    constructor() {
        super(...arguments);
    }
    async onInit() {
        this.initReeller();
    }
    async onDestroy() {
        this.reeller && this.reeller.destroy();
    }
    initReeller() {
        const t = {container: this.el, wrapper: '.items', itemSelector: '.item', speed: 30, reversed: !0};
        (window.innerWidth > 768 &&
            (t.plugins = {scroller: {multiplier: 0.3, speed: 1.5, threshold: 1, reversed: !0, bothDirection: !1}}),
            (this.reeller = new gs(t)));
    }
}
ae.define('LogoReelSection', xc, '.LogoReelSection');
class Tc extends oe {
    isShifted;
    items;
    item;
    mm;
    constructor(...t) {
        (super(...t),
            (this.isShifted = this.el.classList.contains('-shifted')),
            (this.items = this.el.querySelector('.items')),
            (this.item = this.el.querySelectorAll('.item')),
            (this.mm = it.matchMedia()));
    }
    async onInit() {
        (this.magicParallax(), this.magicShow());
    }
    async onDestroy() {
        this.mm.kill();
    }
    magicParallax() {
        this.mm.add('(min-width: 768px)', () => {
            this.item.forEach((t, e) => {
                this.isShifted
                    ? sr(t, {fromY: e % 2 ? '10%' : '20%', toY: e % 2 ? '-20%' : '0%'}, {trigger: this.items})
                    : sr(t, {fromY: e % 2 ? '10%' : '0%', toY: e % 2 ? '-70%' : '-40%'}, {trigger: this.items});
            });
        });
    }
    magicShow() {
        this.item.length && Ci(this.item);
    }
}
ae.define('FeaturesSection', Tc, '.FeaturesSection');
/*!
 * DrawSVGPlugin 3.13.0
 * https://gsap.com
 *
 * @license Copyright 2008-2025, GreenSock. All rights reserved.
 * Subject to the terms at https://gsap.com/standard-license
 * @author: Jack Doyle, jack@greensock.com
 */ var Qe,
    Io,
    ln,
    _u,
    gu,
    Ma,
    ao,
    mu,
    yu = function () {
        return typeof window < 'u';
    },
    vu = function () {
        return Qe || (yu() && (Qe = window.gsap) && Qe.registerPlugin && Qe);
    },
    Ec = /[-+=\.]*\d+[\.e\-\+]*\d*[e\-\+]*\d*/gi,
    An = {rect: ['width', 'height'], circle: ['r', 'r'], ellipse: ['rx', 'ry'], line: ['x2', 'y2']},
    Vi = function (t) {
        return Math.round(t * 1e4) / 1e4;
    },
    ui = function (t) {
        return parseFloat(t) || 0;
    },
    Da = function (t, e) {
        var i = ui(t);
        return ~t.indexOf('%') ? (i / 100) * e : i;
    },
    Ls = function (t, e) {
        return ui(t.getAttribute(e));
    },
    Hs = Math.sqrt,
    Ra = function (t, e, i, r, s, o) {
        return Hs(Math.pow((ui(i) - ui(t)) * s, 2) + Math.pow((ui(r) - ui(e)) * o, 2));
    },
    La = function (t) {
        return console.warn(t);
    },
    wu = function (t) {
        return t.getAttribute('vector-effect') === 'non-scaling-stroke';
    },
    Cc = 1,
    kc = function (t, e, i) {
        var r = t.indexOf(' '),
            s,
            o;
        return (
            r < 0 ? ((s = i !== void 0 ? i + '' : t), (o = t)) : ((s = t.substr(0, r)), (o = t.substr(r + 1))),
            (s = Da(s, e)),
            (o = Da(o, e)),
            s > o ? [o, s] : [s, o]
        );
    },
    $s = function (t) {
        if (((t = Io(t)[0]), !t)) return 0;
        var e = t.tagName.toLowerCase(),
            i = t.style,
            r = 1,
            s = 1,
            o,
            a,
            l,
            u,
            h,
            f,
            d;
        wu(t) && ((s = t.getScreenCTM()), (r = Hs(s.a * s.a + s.b * s.b)), (s = Hs(s.d * s.d + s.c * s.c)));
        try {
            a = t.getBBox();
        } catch {
            La("Some browsers won't measure invisible elements (like display:none or masks inside defs).");
        }
        var c = a || {x: 0, y: 0, width: 0, height: 0},
            _ = c.x,
            p = c.y,
            m = c.width,
            w = c.height;
        if (
            ((!a || (!m && !w)) &&
                An[e] &&
                ((m = Ls(t, An[e][0])),
                (w = Ls(t, An[e][1])),
                e !== 'rect' && e !== 'line' && ((m *= 2), (w *= 2)),
                e === 'line' && ((_ = Ls(t, 'x1')), (p = Ls(t, 'y1')), (m = Math.abs(m - _)), (w = Math.abs(w - p)))),
            e === 'path')
        )
            ((u = i.strokeDasharray),
                (i.strokeDasharray = 'none'),
                (o = t.getTotalLength() || 0),
                Vi(r) !== Vi(s) &&
                    !Ma &&
                    (Ma = 1) &&
                    La(
                        "Warning: <path> length cannot be measured when vector-effect is non-scaling-stroke and the element isn't proportionally scaled.",
                    ),
                (o *= (r + s) / 2),
                (i.strokeDasharray = u));
        else if (e === 'rect') o = m * 2 * r + w * 2 * s;
        else if (e === 'line') o = Ra(_, p, _ + m, p + w, r, s);
        else if (e === 'polyline' || e === 'polygon')
            for (
                l = t.getAttribute('points').match(Ec) || [], e === 'polygon' && l.push(l[0], l[1]), o = 0, h = 2;
                h < l.length;
                h += 2
            )
                o += Ra(l[h - 2], l[h - 1], l[h], l[h + 1], r, s) || 0;
        else
            (e === 'circle' || e === 'ellipse') &&
                ((f = (m / 2) * r), (d = (w / 2) * s), (o = Math.PI * (3 * (f + d) - Hs((3 * f + d) * (f + 3 * d)))));
        return o || 0;
    },
    Fa = function (t, e) {
        if (((t = Io(t)[0]), !t)) return [0, 0];
        e || (e = $s(t) + 1);
        var i = ln.getComputedStyle(t),
            r = i.strokeDasharray || '',
            s = ui(i.strokeDashoffset),
            o = r.indexOf(',');
        return (
            o < 0 && (o = r.indexOf(' ')),
            (r = o < 0 ? e : ui(r.substr(0, o))),
            r > e && (r = e),
            [-s || 0, r - s || 0]
        );
    },
    za = function () {
        yu() &&
            ((ln = window),
            (gu = Qe = vu()),
            (Io = Qe.utils.toArray),
            (ao = Qe.core.getStyleSaver),
            (mu = Qe.core.reverting || function () {}),
            (_u = ((ln.navigator || {}).userAgent || '').indexOf('Edge') !== -1));
    },
    Su = {
        version: '3.13.0',
        name: 'drawSVG',
        register: function (t) {
            ((Qe = t), za());
        },
        init: function (t, e, i, r, s) {
            if (!t.getBBox) return !1;
            gu || za();
            var o = $s(t),
                a,
                l,
                u;
            return (
                (this.styles = ao && ao(t, 'strokeDashoffset,strokeDasharray,strokeMiterlimit')),
                (this.tween = i),
                (this._style = t.style),
                (this._target = t),
                e + '' == 'true' ? (e = '0 100%') : e ? (e + '').indexOf(' ') === -1 && (e = '0 ' + e) : (e = '0 0'),
                (a = Fa(t, o)),
                (l = kc(e, o, a[0])),
                (this._length = Vi(o)),
                (this._dash = Vi(a[1] - a[0])),
                (this._offset = Vi(-a[0])),
                (this._dashPT = this.add(this, '_dash', this._dash, Vi(l[1] - l[0]), 0, 0, 0, 0, 0, 1)),
                (this._offsetPT = this.add(this, '_offset', this._offset, Vi(-l[0]), 0, 0, 0, 0, 0, 1)),
                _u &&
                    ((u = ln.getComputedStyle(t)),
                    u.strokeLinecap !== u.strokeLinejoin &&
                        ((l = ui(u.strokeMiterlimit)), this.add(t.style, 'strokeMiterlimit', l, l + 0.01))),
                (this._live = wu(t) || ~(e + '').indexOf('live')),
                (this._nowrap = ~(e + '').indexOf('nowrap')),
                this._props.push('drawSVG'),
                Cc
            );
        },
        render: function (t, e) {
            if (e.tween._time || !mu()) {
                var i = e._pt,
                    r = e._style,
                    s,
                    o,
                    a,
                    l;
                if (i) {
                    for (
                        e._live &&
                        ((s = $s(e._target)),
                        s !== e._length &&
                            ((o = s / e._length),
                            (e._length = s),
                            e._offsetPT && ((e._offsetPT.s *= o), (e._offsetPT.c *= o)),
                            e._dashPT ? ((e._dashPT.s *= o), (e._dashPT.c *= o)) : (e._dash *= o)));
                        i;

                    )
                        (i.r(t, i.d), (i = i._next));
                    ((a = e._dash || (t && t !== 1 && 1e-4) || 0),
                        (s = e._length - a + 0.1),
                        (l = e._offset),
                        a &&
                            l &&
                            a + Math.abs(l % e._length) > e._length - 0.05 &&
                            (l += l < 0 ? 0.005 : -0.005) &&
                            (s += 0.005),
                        (r.strokeDashoffset = a ? l : l + 0.001),
                        (r.strokeDasharray =
                            s < 0.1 ? 'none' : a ? a + 'px,' + (e._nowrap ? 999999 : s) + 'px' : '0px, 999999px'));
                }
            } else e.styles.revert();
        },
        getLength: $s,
        getPosition: Fa,
    };
vu() && Qe.registerPlugin(Su);
it.registerPlugin(Su);
class Pc extends oe {
    pathStroke;
    pathOther;
    constructor(...t) {
        (super(...t),
            (this.pathStroke = this.el.querySelectorAll('path[stroke]')),
            (this.pathOther = this.el.querySelectorAll('path:not([stroke]), rect')),
            this.magicShow());
    }
    magicShow() {
        L.create({trigger: this.el, animation: this.tlShow(), once: !0});
    }
    tlShow() {
        const t = it.timeline();
        return (
            t.fromTo(this.pathStroke, {drawSVG: '0%'}, {drawSVG: '100%', duration: 2, ease: 'power2.inOut'}, 0),
            t.from(this.pathOther, {opacity: 0}, 1),
            t
        );
    }
}
ae.define('PhishingChartFigure', Pc, '.PhishingChartFigure');
class Oc extends oe {
    reqRecaptchaToken;
    input;
    submitBtn;
    modalSuccess;
    modalError;
    modalErrorText;
    modalErrorTextDefault;
    constructor(...t) {
        (super(...t),
            (this.modalSuccess = document.querySelector('#modal-contact-success')),
            (this.modalError = document.querySelector('#modal-contact-error')),
            (this.modalErrorText = this.modalError?.querySelector('.text')),
            (this.modalErrorTextDefault = this.modalErrorText?.innerText),
            (this.reqRecaptchaToken = ''),
            (this.input = this.el.querySelectorAll('input, select, textarea')),
            (this.submitBtn = this.el.querySelector('button[type=submit]')));
    }
    async onInit() {
        (this.bindForm(), this.bindInputs(), this.checkValidity());
    }
    bindForm() {
        this.el.addEventListener('submit', async (t) => {
            (t.preventDefault(),
                window.grecaptcha && this.el.dataset.rcsitekey
                    ? window.grecaptcha.ready(() => {
                          window.grecaptcha.execute(this.el.dataset.rcsitekey, {action: 'submit'}).then((e) => {
                              ((this.reqRecaptchaToken = e), this.submitForm());
                          });
                      })
                    : this.submitForm());
        });
    }
    bindInputs() {
        this.input.forEach((t) => {
            (t.addEventListener('change', () => this.checkValidity()),
                t.addEventListener('keyup', () => this.checkValidity()));
        });
    }
    checkValidity() {
        this.submitBtn && (this.submitBtn.disabled = !this.el.checkValidity());
    }
    submitForm() {
        const t = new FormData(this.el);
        (this.reqRecaptchaToken && t.append('g-recaptcha-response', this.reqRecaptchaToken),
            this.setLoadingState(),
            fetch(this.el.action, {method: 'POST', body: t, cache: 'no-cache'})
                .then((e) => {
                    if (e.redirected && e.url) return ((window.location.href = e.url), !1);
                    if (!e.ok) return (this.setErrorState(e.statusText), !1);
                    this.setSuccessState();
                })
                .catch(() => {
                    this.setErrorState();
                }));
    }
    resetForm() {
        (this.el.reset(), this.submitBtn?.setAttribute('disabled', 'disabled'));
    }
    setLoadingState() {
        this.submitBtn?.setAttribute('disabled', 'disabled');
    }
    removeLoadingState() {
        this.submitBtn?.removeAttribute('disabled');
    }
    setSuccessState() {
        (this.removeLoadingState(), this.resetForm(), this.modalSuccess?.showModal());
    }
    setErrorState(t = '') {
        (this.removeLoadingState(),
            this.modalErrorText && (this.modalErrorText.innerText = t || this.modalErrorTextDefault),
            this.modalError?.showModal());
    }
}
ae.define('ContactForm', Oc, '.ContactForm');
class Ac extends oe {
    items;
    item;
    mm;
    constructor(...t) {
        (super(...t),
            (this.items = this.el.querySelector('.items')),
            (this.item = this.el.querySelectorAll('.item')),
            (this.mm = it.matchMedia()));
    }
    async onInit() {
        (this.magicParallax(), this.magicShow());
    }
    async onDestroy() {
        this.mm.kill();
    }
    magicParallax() {
        this.mm.add('(min-width: 768px)', () => {
            this.item.forEach((t, e) => {
                sr(t, {fromY: (e % 2, '0%'), toY: e % 2 ? '0%' : '-20%'}, {trigger: this.items});
            });
        });
    }
    magicShow() {
        this.item.length && Ci(this.item);
    }
}
ae.define('SynergySection', Ac, '.SynergySection');
class Mc extends oe {
    isBg;
    items;
    item;
    mm;
    constructor(...t) {
        (super(...t),
            (this.items = this.el.querySelector('.items')),
            (this.item = this.el.querySelectorAll('.item')),
            (this.isBg = this.el.classList.contains('-bg')),
            (this.mm = it.matchMedia()));
    }
    async onInit() {
        (this.magicParallax(), this.magicShow());
    }
    async onDestroy() {
        this.mm.kill();
    }
    magicParallax() {
        this.isBg ||
            this.mm.add('(min-width: 768px)', () => {
                this.item.forEach((t, e) => {
                    sr(t, {fromY: e % 2 ? '0%' : '10%', toY: e % 2 ? '0%' : '-10%'}, {trigger: this.items});
                });
            });
    }
    magicShow() {
        this.isBg || (this.item.length && Ci(this.item));
    }
}
ae.define('HighlightSection', Mc, '.HighlightSection');
class Dc extends oe {
    constructor(...t) {
        super(...t);
    }
    async onInit() {
        (this.bindCloses(), this.bindOpens());
    }
    async onEnter() {
        window.location.hash && window.location.hash.substring(1) === this.el.id && this.el.showModal();
    }
    bindCloses() {
        this.el.querySelectorAll('[data-modal-close]').forEach((t) => {
            t.addEventListener('click', () => this.el.close());
        });
    }
    bindOpens() {
        this.el.id &&
            document.querySelectorAll(`[data-modal-open='#${this.el.id}']`).forEach((t) => {
                (t.removeAttribute('data-modal-open'), t.addEventListener('click', () => this.el.showModal()));
            });
    }
}
ae.define('BoxModal', Dc, '.BoxModal');
class Rc extends oe {
    items;
    item;
    mm;
    constructor(...t) {
        (super(...t),
            (this.items = this.el.querySelector('.items')),
            (this.item = this.el.querySelectorAll('.item')),
            (this.mm = it.matchMedia()));
    }
    async onInit() {
        (this.magicParallax(), this.magicShow());
    }
    async onDestroy() {
        this.mm.kill();
    }
    magicParallax() {
        this.mm.add('(min-width: 768px)', () => {
            const t = ['-40%', '-20%', '0%', '20%', '40%'],
                e = ['40%', '20%', '0%', '-20%', '-40%'];
            (this.item.forEach((i, r) => {
                const s = r % 5;
                sr(i, {fromY: t[s], toY: e[s]}, {trigger: this.items});
            }),
                L.create({
                    trigger: this.items,
                    animation: this.tlScroll(),
                    start: 'top bottom',
                    end: 'bottom center',
                    scrub: !0,
                }));
        });
    }
    tlScroll() {
        const t = it.timeline();
        return (
            this.items.querySelectorAll('.item__overlay').forEach((e) => {
                t.to(e, {opacity: 1});
            }),
            t
        );
    }
    magicShow() {
        this.item.length && Ci(this.item);
    }
}
ae.define('HowItWorksSection', Rc, '.HowItWorksSection');
class Lc extends oe {
    reqRecaptchaToken;
    input;
    submitBtn;
    modalSuccess;
    modalError;
    modalErrorText;
    modalErrorTextDefault;
    constructor(...t) {
        (super(...t),
            (this.modalSuccess = document.querySelector('#modal-subscribe-success')),
            (this.modalError = document.querySelector('#modal-subscribe-error')),
            (this.modalErrorText = this.modalError?.querySelector('.text')),
            (this.modalErrorTextDefault = this.modalErrorText?.innerText),
            (this.reqRecaptchaToken = ''),
            (this.input = this.el.querySelectorAll('input, select, textarea')),
            (this.submitBtn = this.el.querySelector('button[type=submit]')));
    }
    async onInit() {
        (this.bindForm(), this.bindInputs(), this.checkValidity());
    }
    bindForm() {
        this.el.addEventListener('submit', async (t) => {
            (t.preventDefault(),
                window.grecaptcha && this.el.dataset.rcsitekey
                    ? window.grecaptcha.ready(() => {
                          window.grecaptcha.execute(this.el.dataset.rcsitekey, {action: 'submit'}).then((e) => {
                              ((this.reqRecaptchaToken = e), this.submitForm());
                          });
                      })
                    : this.submitForm());
        });
    }
    bindInputs() {
        this.input.forEach((t) => {
            (t.addEventListener('change', () => this.checkValidity()),
                t.addEventListener('keyup', () => this.checkValidity()));
        });
    }
    checkValidity() {
        this.submitBtn && (this.submitBtn.disabled = !this.el.checkValidity());
    }
    submitForm() {
        const t = new FormData(this.el);
        (this.reqRecaptchaToken && t.append('g-recaptcha-response', this.reqRecaptchaToken),
            this.setLoadingState(),
            fetch(this.el.action, {method: 'POST', body: t, cache: 'no-cache'})
                .then((e) => {
                    if (e.redirected && e.url) return ((window.location.href = e.url), !1);
                    if (!e.ok) return (this.setErrorState(e.statusText), !1);
                    this.setSuccessState();
                })
                .catch(() => {
                    this.setErrorState();
                }));
    }
    resetForm() {
        (this.el.reset(), this.submitBtn?.setAttribute('disabled', 'disabled'));
    }
    setLoadingState() {
        this.submitBtn?.setAttribute('disabled', 'disabled');
    }
    removeLoadingState() {
        this.submitBtn?.removeAttribute('disabled');
    }
    setSuccessState() {
        (this.removeLoadingState(), this.resetForm(), this.modalSuccess?.showModal());
    }
    setErrorState(t = '') {
        (this.removeLoadingState(),
            this.modalErrorText && (this.modalErrorText.innerText = t || this.modalErrorTextDefault),
            this.modalError?.showModal());
    }
}
ae.define('SubscribeForm', Lc, '.SubscribeForm');
export {Dc as B, Oc as C, wc as F, Mc as H, vc as N, Pc as P, bc as S, Tc as a, Ac as b, Rc as c, Lc as d};

