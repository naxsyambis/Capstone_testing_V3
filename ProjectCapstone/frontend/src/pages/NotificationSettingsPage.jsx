import { useState } from 'react'
import { Link } from 'react-router-dom'
import { ArrowLeft, Mail, Bell, Flag, BookOpen, Smile, TrendingUp, Megaphone, Check } from 'lucide-react'
import { ROUTES } from '../utils/constants'

const STORAGE_KEY = 'vidya_notif_prefs'

const DEFAULTS = {
  channels: { email: true, app: true },
  topics: { misi: true, belajar: true, screening: true, laporan: true, pengumuman: false },
}

const CHANNELS = [
  { key: 'app', label: 'Notifikasi di aplikasi', desc: 'Tampil saat Anda membuka Vidya Parent.', icon: Bell },
  { key: 'email', label: 'Email', desc: 'Dikirim ke alamat email akun Anda.', icon: Mail },
]

const TOPICS = [
  { key: 'misi', label: 'Pengingat Parenting Mission', desc: 'Ingatkan misi mingguan yang belum selesai.', icon: Flag },
  { key: 'belajar', label: 'Pengingat Belajar', desc: 'Lanjutkan materi dan learning path Anda.', icon: BookOpen },
  { key: 'screening', label: 'Jadwal Screening Anak', desc: 'Pengingat untuk screening perkembangan anak.', icon: Smile },
  { key: 'laporan', label: 'Laporan Perkembangan', desc: 'Ringkasan perkembangan berkala.', icon: TrendingUp },
  { key: 'pengumuman', label: 'Pengumuman & Pembaruan', desc: 'Fitur baru dan informasi dari Vidya Parent.', icon: Megaphone },
]

function load() {
  try {
    const saved = JSON.parse(localStorage.getItem(STORAGE_KEY))
    if (!saved) return DEFAULTS
    return {
      channels: { ...DEFAULTS.channels, ...saved.channels },
      topics: { ...DEFAULTS.topics, ...saved.topics },
    }
  } catch {
    return DEFAULTS
  }
}

function Switch({ checked, onChange, label }) {
  return (
    <button
      type="button"
      role="switch"
      aria-checked={checked}
      aria-label={label}
      onClick={() => onChange(!checked)}
      className={`relative inline-flex h-7 w-12 shrink-0 items-center rounded-full transition-colors ${
        checked ? 'bg-brand-600' : 'bg-slate-300'
      }`}
    >
      <span
        className={`inline-block size-5 rounded-full bg-white shadow transition-transform ${
          checked ? 'translate-x-6' : 'translate-x-1'
        }`}
      />
    </button>
  )
}

function Row({ icon: Icon, label, desc, checked, onChange }) {
  return (
    <li className="flex items-center gap-4 py-4">
      <span className="flex size-10 shrink-0 items-center justify-center rounded-xl bg-brand-100 text-brand-600">
        <Icon size={20} aria-hidden="true" />
      </span>
      <div className="min-w-0 flex-1">
        <p className="font-medium text-slate-900">{label}</p>
        <p className="text-sm text-slate-500">{desc}</p>
      </div>
      <Switch checked={checked} onChange={onChange} label={label} />
    </li>
  )
}

export default function NotificationSettingsPage() {
  const [prefs, setPrefs] = useState(load)
  const [saved, setSaved] = useState(true)

  const toggle = (group, key) => (value) => {
    setPrefs((p) => ({ ...p, [group]: { ...p[group], [key]: value } }))
    setSaved(false)
  }

  const handleSave = () => {
    try {
      localStorage.setItem(STORAGE_KEY, JSON.stringify(prefs))
    } catch {
      /* abaikan jika penyimpanan diblokir */
    }
    setSaved(true)
  }

  const handleReset = () => {
    setPrefs(DEFAULTS)
    setSaved(false)
  }

  return (
    <main className="mx-auto w-full max-w-2xl px-4 py-8">
      <Link
        to={ROUTES.PROFILE}
        className="mb-6 inline-flex items-center gap-2 text-sm font-medium text-slate-600 hover:text-brand-600"
      >
        <ArrowLeft size={18} aria-hidden="true" />
        Kembali ke Profil
      </Link>

      <h1 className="text-2xl font-bold text-slate-900">Pengaturan Notifikasi</h1>
      <p className="mt-1 text-slate-600">Atur kapan dan lewat mana Anda ingin diingatkan.</p>

      <section className="mt-6 rounded-2xl border border-slate-100 bg-white px-5 shadow-sm">
        <h2 className="pt-5 text-sm font-semibold uppercase tracking-wide text-slate-500">
          Saluran Notifikasi
        </h2>
        <ul className="divide-y divide-slate-100">
          {CHANNELS.map(({ key, ...item }) => (
            <Row key={key} {...item} checked={prefs.channels[key]} onChange={toggle('channels', key)} />
          ))}
        </ul>
      </section>

      <section className="mt-6 rounded-2xl border border-slate-100 bg-white px-5 shadow-sm">
        <h2 className="pt-5 text-sm font-semibold uppercase tracking-wide text-slate-500">
          Jenis Notifikasi
        </h2>
        <ul className="divide-y divide-slate-100">
          {TOPICS.map(({ key, ...item }) => (
            <Row key={key} {...item} checked={prefs.topics[key]} onChange={toggle('topics', key)} />
          ))}
        </ul>
      </section>

      <div className="mt-6 flex flex-col-reverse gap-3 sm:flex-row sm:items-center sm:justify-end">
        <button
          type="button"
          onClick={handleReset}
          className="rounded-xl px-5 py-3 text-sm font-medium text-slate-600 hover:bg-slate-100"
        >
          Kembalikan Default
        </button>
        <button
          type="button"
          onClick={handleSave}
          disabled={saved}
          className="inline-flex items-center justify-center gap-2 rounded-xl bg-brand-600 px-6 py-3 text-sm font-semibold text-white transition hover:bg-brand-700 disabled:cursor-default disabled:bg-slate-200 disabled:text-slate-500"
        >
          {saved ? (
            <>
              <Check size={18} aria-hidden="true" />
              Tersimpan
            </>
          ) : (
            'Simpan Perubahan'
          )}
        </button>
      </div>
    </main>
  )
}