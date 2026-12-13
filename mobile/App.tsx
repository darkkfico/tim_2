import React, { useState } from 'react';
import {
  StyleSheet,
  Text,
  View,
  ScrollView,
  TouchableOpacity,
  TextInput,
  SafeAreaView,
  Switch,
  Alert,
  ActivityIndicator,
  StatusBar,
  Platform,
} from 'react-native';
import { NavigationContainer } from '@react-navigation/native';
import { createBottomTabNavigator } from '@react-navigation/bottom-tabs';
import Slider from '@react-native-community/slider';
import * as SecureStore from 'expo-secure-store';
import {
  Home,
  Sliders,
  Briefcase,
  BarChart3,
  User,
  TrendingUp,
  ShieldCheck,
  ArrowUpRight,
  Building2,
  MapPin,
  LogOut,
  CheckCircle2,
} from 'lucide-react-native';

// ==========================================
// 1. КОНФИГУРАЦИЈА ЗА ПОВРЗУВАЊЕ СО LARAVEL API
// ==========================================
const API_BASE_URL =
  Platform.OS === 'web'
    ? 'http://127.0.0.1:8000/api'
    : 'http://192.168.1.234:8000/api';

const USE_DEMO_FALLBACK = false;

// Универзален storage (localStorage на веб, SecureStore на телефон)
const tokenStorage = {
  async get(): Promise<string | null> {
    if (Platform.OS === 'web') {
      return typeof window !== 'undefined' ? window.localStorage.getItem('rem_token') : null;
    }
    return SecureStore.getItemAsync('rem_token');
  },
  async set(value: string): Promise<void> {
    if (Platform.OS === 'web') {
      if (typeof window !== 'undefined') window.localStorage.setItem('rem_token', value);
      return;
    }
    await SecureStore.setItemAsync('rem_token', value);
  },
  async remove(): Promise<void> {
    if (Platform.OS === 'web') {
      if (typeof window !== 'undefined') window.localStorage.removeItem('rem_token');
      return;
    }
    await SecureStore.deleteItemAsync('rem_token');
  },
};

// Универзален alert (работи и на веб и на телефон)
const notify = (title: string, message: string) => {
  if (Platform.OS === 'web') {
    window.alert(`${title}\n\n${message}`);
  } else {
    Alert.alert(title, message);
  }
};

// ==========================================
// 2. ТИПОВИ (УСОГЛАСЕНИ СО LARAVEL МОДЕЛИТЕ)
// ==========================================
interface UserProfile {
  id: number;
  name: string;
  email: string;
  investor_code: string;
  total_invested: number;
  expected_annual_return: number;
  is_public_profile: boolean;
  is_anonymous?: boolean;
}

interface InvestmentCategory {
  id: number;
  name: string;
  slug: string;
  color: string;
  expected_yield: number;
  risk_level: 'Низок' | 'Среден' | 'Висок';
}

interface PlanAllocation {
  category_id: number;
  percentage: number;
}

interface Project {
  id: number;
  title: string;
  location: string;
  category_name: string;
  target_amount: number;
  raised_amount: number;
  expected_roi: number;
  duration_months: number;
  status: 'Активен' | 'Во изградба' | 'Завршен';
}

// ==========================================
// 3. РЕЗЕРВНИ ПОДАТОЦИ
// ==========================================
const MOCK_USER: UserProfile = {
  id: 1,
  name: 'Петар Инвеститор',
  email: 'admin@rem.mk',
  investor_code: 'REM-2026-084',
  total_invested: 45000,
  expected_annual_return: 11.4,
  is_public_profile: true,
};

const MOCK_CATEGORIES: InvestmentCategory[] = [
  { id: 1, name: 'Станбени комплекси', slug: 'residential', color: '#10B981', expected_yield: 9.5, risk_level: 'Низок' },
  { id: 2, name: 'Комерцијални објекти', slug: 'commercial', color: '#3B82F6', expected_yield: 12.0, risk_level: 'Среден' },
  { id: 3, name: 'Индустриски зони', slug: 'industrial', color: '#F59E0B', expected_yield: 14.2, risk_level: 'Среден' },
  { id: 4, name: 'Земјиште и развој', slug: 'land', color: '#8B5CF6', expected_yield: 16.5, risk_level: 'Висок' },
];

const MOCK_PROJECTS: Project[] = [
  {
    id: 101,
    title: 'Vodno Panorama Residences',
    location: 'Скопје, Водно',
    category_name: 'Станбени комплекси',
    target_amount: 1200000,
    raised_amount: 980000,
    expected_roi: 10.5,
    duration_months: 18,
    status: 'Во изградба',
  },
  {
    id: 102,
    title: 'East Gate Business Hub II',
    location: 'Скопје, Гази Баба',
    category_name: 'Комерцијални објекти',
    target_amount: 2500000,
    raised_amount: 1850000,
    expected_roi: 12.8,
    duration_months: 24,
    status: 'Активен',
  },
  {
    id: 103,
    title: 'Ohrid Lakefront Boutique',
    location: 'Охрид, Центар',
    category_name: 'Станбени комплекси',
    target_amount: 850000,
    raised_amount: 850000,
    expected_roi: 11.2,
    duration_months: 12,
    status: 'Завршен',
  },
];

// ==========================================
// 4. API СЕРВИС
// ==========================================
async function apiFetch<T>(endpoint: string, options: RequestInit = {}): Promise<T> {
  const token = await tokenStorage.get();
  const controller = new AbortController();
  const timeout = setTimeout(() => controller.abort(), 15000);

  try {
    const res = await fetch(`${API_BASE_URL}${endpoint}`, {
      ...options,
      signal: controller.signal,
      headers: {
        Accept: 'application/json',
        'Content-Type': 'application/json',
        ...(token ? { Authorization: `Bearer ${token}` } : {}),
        ...options.headers,
      },
    });
    clearTimeout(timeout);
    if (!res.ok) {
      const errText = await res.text();
      throw new Error(`HTTP ${res.status}: ${errText}`);
    }
    return await res.json();
  } catch (err: any) {
    clearTimeout(timeout);
    throw err;
  }
}

function normalizeUser(prev: UserProfile, incoming?: Partial<UserProfile>): UserProfile {
  if (!incoming) return prev;
  const isPublic =
    typeof incoming.is_public_profile === 'boolean'
      ? incoming.is_public_profile
      : typeof incoming.is_anonymous === 'boolean'
        ? !incoming.is_anonymous
        : prev.is_public_profile;

  return {
    ...prev,
    ...incoming,
    name: incoming.name || prev.name || 'Инвеститор',
    email: incoming.email || prev.email || '',
    investor_code: incoming.investor_code || prev.investor_code || `REM-2026-${String(incoming.id ?? 1).padStart(3, '0')}`,
    total_invested: Number(incoming.total_invested ?? prev.total_invested ?? 0),
    expected_annual_return: Number(incoming.expected_annual_return ?? prev.expected_annual_return ?? 0),
    is_public_profile: isPublic,
  };
}

const Tab = createBottomTabNavigator();

// ==========================================
// 5. ГЛАВНА АПЛИКАЦИЈА
// ==========================================
export default function App() {
  const [isAuthenticated, setIsAuthenticated] = useState(false);
  const [loading, setLoading] = useState(false);
  const [isLiveMode, setIsLiveMode] = useState(false);

  // Податоци
  const [user, setUser] = useState<UserProfile>(MOCK_USER);
  const [categories, setCategories] = useState<InvestmentCategory[]>(MOCK_CATEGORIES);
  const [projects, setProjects] = useState<Project[]>(MOCK_PROJECTS);
  const [allocations, setAllocations] = useState<Record<number, number>>({
  1: 30,
  2: 20,
  3: 20,
  4: 10,
  5: 10,
  6: 10,
});

  // Login форма
  const [email, setEmail] = useState('admin@rem.mk');
  const [password, setPassword] = useState('12345678');

  const handleLogin = async () => {
    setLoading(true);
    try {
      const data = await apiFetch<{ token: string; user?: Partial<UserProfile> }>('/login', {
        method: 'POST',
        body: JSON.stringify({ email, password }),
      });
      await tokenStorage.set(data.token);
      setUser((prev) => normalizeUser(prev, data.user));
      setIsLiveMode(true);
      setIsAuthenticated(true);
      loadDashboard();
    } catch (err: any) {
      if (USE_DEMO_FALLBACK) {
        setIsLiveMode(false);
        setIsAuthenticated(true);
      } else {
        notify('Грешка при најава', err?.message || 'Непозната грешка');
      }
    } finally {
      setLoading(false);
    }
  };

  const loadDashboard = async () => {
    try {
      const data = await apiFetch<{
        user?: Partial<UserProfile>;
        categories?: InvestmentCategory[];
        projects?: Project[];
        allocations?: PlanAllocation[];
      }>('/dashboard');

      if (data.user) {
        setUser((prev) => normalizeUser(prev, data.user));
      }
      if (Array.isArray(data.categories) && data.categories.length > 0) {
        setCategories(data.categories);
      }
      if (Array.isArray(data.projects) && data.projects.length > 0) {
        setProjects(data.projects);
      }
      if (Array.isArray(data.allocations) && data.allocations.length > 0) {
        const map: Record<number, number> = {};
        data.allocations.forEach((a) => (map[a.category_id] = Number(a.percentage ?? 0)));
        setAllocations(map);
      }
      setIsLiveMode(true);
    } catch {
      // Останува на веќе вчитаните податоци
    }
  };

  const handleLogout = async () => {
    await tokenStorage.remove();
    setIsAuthenticated(false);
    setIsLiveMode(false);
  };

  if (!isAuthenticated) {
    return (
      <SafeAreaView style={styles.loginContainer}>
        <StatusBar barStyle="light-content" />
        <View style={[styles.loginCard, Platform.OS === 'web' && styles.webFrame]}>
          <View style={styles.brandBadge}>
            <Building2 color="#10B981" size={28} />
            <Text style={styles.brandName}>REM INVEST</Text>
          </View>
          <Text style={styles.loginTitle}>Инвеститорски Портал</Text>
          <Text style={styles.loginSubtitle}>
            Следете го вашето портфолио на недвижности и приноси во реално време.
          </Text>

          <Text style={styles.inputLabel}>Е-пошта</Text>
          <TextInput
            style={styles.input}
            value={email}
            onChangeText={setEmail}
            autoCapitalize="none"
            keyboardType="email-address"
            placeholderTextColor="#64748B"
          />

          <Text style={styles.inputLabel}>Лозинка</Text>
          <TextInput
            style={styles.input}
            value={password}
            onChangeText={setPassword}
            secureTextEntry
            placeholderTextColor="#64748B"
          />

          <TouchableOpacity style={styles.primaryButton} onPress={handleLogin} disabled={loading}>
            {loading ? (
              <ActivityIndicator color="#0F172A" />
            ) : (
              <Text style={styles.primaryButtonText}>Најави се</Text>
            )}
          </TouchableOpacity>
        </View>
      </SafeAreaView>
    );
  }

  return (
    <View style={styles.appOuter}>
      <View style={[styles.appInner, Platform.OS === 'web' && styles.webAppContainer]}>
        <NavigationContainer>
          <StatusBar barStyle="light-content" />
          <Tab.Navigator
            screenOptions={{
              headerShown: false,
              tabBarStyle: {
                backgroundColor: '#0F172A',
                borderTopColor: '#1E293B',
                height: 64,
                paddingBottom: 8,
                paddingTop: 6,
              },
              tabBarActiveTintColor: '#10B981',
              tabBarInactiveTintColor: '#64748B',
            }}
          >
            <Tab.Screen
              name="Почетна"
              options={{ tabBarIcon: ({ color, size }) => <Home color={color} size={size} /> }}
            >
              {() => <DashboardScreen user={user} projects={projects} isLiveMode={isLiveMode} />}
            </Tab.Screen>

            <Tab.Screen
              name="План"
              options={{ tabBarIcon: ({ color, size }) => <Sliders color={color} size={size} /> }}
            >
              {() => (
                <PlanScreen
  categories={categories}
  allocations={allocations}
  setAllocations={setAllocations}
  totalInvested={Number(user?.total_invested ?? 0)}
  onPlanSaved={(newCapital) => setUser((prev) => ({ ...prev, total_invested: newCapital }))}
/>
              )}
            </Tab.Screen>

            <Tab.Screen
              name="Проекти"
              options={{ tabBarIcon: ({ color, size }) => <Briefcase color={color} size={size} /> }}
            >
              {() => <ProjectsScreen projects={projects} />}
            </Tab.Screen>

            <Tab.Screen
              name="Анализи"
              options={{ tabBarIcon: ({ color, size }) => <BarChart3 color={color} size={size} /> }}
            >
              {() => <AnalyticsScreen user={user} categories={categories} allocations={allocations} />}
            </Tab.Screen>

            <Tab.Screen
              name="Профил"
              options={{ tabBarIcon: ({ color, size }) => <User color={color} size={size} /> }}
            >
              {() => (
                <ProfileScreen
                  user={user}
                  setUser={setUser}
                  isLiveMode={isLiveMode}
                  onLogout={handleLogout}
                />
              )}
            </Tab.Screen>
          </Tab.Navigator>
        </NavigationContainer>
      </View>
    </View>
  );
}

// ==========================================
// ТАБ 1: ПОЧЕТНА (DASHBOARD)
// ==========================================
function DashboardScreen({
  user,
  projects,
  isLiveMode,
}: {
  user: UserProfile;
  projects: Project[];
  isLiveMode: boolean;
}) {
  const totalInvested = Number(user?.total_invested ?? 0);
  const expectedReturn = Number(user?.expected_annual_return ?? 0);
  const annualProfit = Math.round((totalInvested * expectedReturn) / 100);

  return (
    <SafeAreaView style={styles.screen}>
      <ScrollView contentContainerStyle={styles.scrollContent}>
        <View style={styles.headerRow}>
          <View>
            <Text style={styles.greeting}>Добредојде назад,</Text>
            <Text style={styles.headerTitle}>{user?.name || 'Инвеститор'}</Text>
          </View>
          <View style={[styles.statusPill, { backgroundColor: isLiveMode ? '#064E3B' : '#1E293B' }]}>
            <View style={[styles.statusDot, { backgroundColor: isLiveMode ? '#10B981' : '#F59E0B' }]} />
            <Text style={styles.statusText}>{isLiveMode ? 'API Живо' : 'Demo Режим'}</Text>
          </View>
        </View>

        <View style={styles.heroCard}>
          <Text style={styles.heroLabel}>Вкупна вредност на портфолио</Text>
          <Text style={styles.heroAmount}>€{totalInvested.toLocaleString()}</Text>
          <View style={styles.heroStatsRow}>
            <View style={styles.heroStat}>
              <TrendingUp color="#10B981" size={16} />
              <Text style={styles.heroStatText}>+{expectedReturn}% год. принос</Text>
            </View>
            <View style={styles.heroStat}>
              <ArrowUpRight color="#10B981" size={16} />
              <Text style={styles.heroStatText}>+€{annualProfit.toLocaleString()} / год.</Text>
            </View>
          </View>
        </View>

        <Text style={styles.sectionTitle}>Активни можности за инвестирање</Text>
        {projects.slice(0, 2).map((project) => {
          const target = Number(project.target_amount ?? 1) || 1;
          const raised = Number(project.raised_amount ?? 0);
          const progress = Math.min(100, Math.round((raised / target) * 100));
          return (
            <View key={project.id} style={styles.card}>
              <View style={styles.cardHeader}>
                <Text style={styles.cardTitle}>{project.title}</Text>
                <Text style={styles.roiBadge}>{project.expected_roi ?? 0}% ROI</Text>
              </View>
              <View style={styles.locationRow}>
                <MapPin color="#94A3B8" size={14} />
                <Text style={styles.locationText}>{project.location}</Text>
              </View>
              <View style={styles.progressBarBg}>
                <View style={[styles.progressBarFill, { width: `${progress}%` }]} />
              </View>
              <View style={styles.cardFooter}>
                <Text style={styles.mutedText}>Собрано: {progress}%</Text>
                <Text style={styles.mutedText}>Рок: {project.duration_months ?? 12} мес.</Text>
              </View>
            </View>
          );
        })}
      </ScrollView>
    </SafeAreaView>
  );
}

// ==========================================
// ТАБ 2: ИНВЕСТИЦИСКИ ПЛАН (АЛОКАЦИЈА)
// ==========================================
function PlanScreen({
  categories,
  allocations,
  setAllocations,
  totalInvested,
  onPlanSaved,
}: {
  categories: InvestmentCategory[];
  allocations: Record<number, number>;
  setAllocations: React.Dispatch<React.SetStateAction<Record<number, number>>>;
  totalInvested: number;
  onPlanSaved?: (newCapital: number) => void;
}) {
  const [saving, setSaving] = useState(false);
  const [capitalInput, setCapitalInput] = useState(String(totalInvested || 45000));

  const parsedCapital = Math.max(0, Number(capitalInput.replace(/[^0-9.]/g, '')) || 0);
  const totalPercent = Object.values(allocations).reduce((acc, v) => acc + Number(v ?? 0), 0);

  const handleSave = async () => {
    if (parsedCapital <= 0) {
      notify('Проверка', 'Внесете валиден износ на капитал поголем од €0.');
      return;
    }
    if (totalPercent !== 100) {
      notify('Проверка', `Вкупната распределба мора да биде 100% (моментално е ${totalPercent}%).`);
      return;
    }
    setSaving(true);
    try {
      const payload = Object.entries(allocations).map(([category_id, percentage]) => ({
        category_id: Number(category_id),
        percentage: Number(percentage),
      }));
      await apiFetch('/plans', {
        method: 'POST',
        body: JSON.stringify({
          total_capital_eur: parsedCapital,
          allocations: payload,
        }),
      });
      onPlanSaved?.(parsedCapital);
      notify('Зачувано', `Инвестицискиот план за €${parsedCapital.toLocaleString()} е ажуриран во базата!`);
    } catch (err: any) {
      notify('Грешка при зачувување', err?.message || 'Планот не успеа да се синхронизира со серверот.');
    } finally {
      setSaving(false);
    }
  };

  return (
    <SafeAreaView style={styles.screen}>
      <ScrollView contentContainerStyle={styles.scrollContent}>
        <Text style={styles.headerTitle}>Инвестициски План</Text>
        <Text style={styles.mutedText}>Внесете го вашиот капитал и прилагодете ја распределбата по сектори.</Text>

        <View style={[styles.card, { marginTop: 16 }]}>
          <Text style={styles.inputLabel}>Капитал за инвестирање (€ EUR)</Text>
          <TextInput
            style={[styles.input, { marginBottom: 0, fontSize: 18, fontWeight: '700' }]}
            value={capitalInput}
            onChangeText={setCapitalInput}
            keyboardType="numeric"
            placeholder="45000"
            placeholderTextColor="#64748B"
          />
        </View>

        <View style={[styles.card, { borderColor: totalPercent === 100 ? '#10B981' : '#EF4444' }]}>
          <View style={styles.cardHeader}>
            <Text style={styles.cardTitle}>Вкупна алокација</Text>
            <Text style={{ color: totalPercent === 100 ? '#10B981' : '#EF4444', fontWeight: '700', fontSize: 18 }}>
              {totalPercent}% / 100%
            </Text>
          </View>
        </View>

        {categories.map((cat) => {
          const pct = Number(allocations[cat.id] ?? 0);
          const amount = Math.round((parsedCapital * pct) / 100);
          return (
            <View key={cat.id} style={styles.card}>
              <View style={styles.cardHeader}>
                <View style={{ flexDirection: 'row', alignItems: 'center', gap: 8 }}>
                  <View style={{ width: 12, height: 12, borderRadius: 6, backgroundColor: cat.color || '#10B981' }} />
                  <Text style={styles.cardTitle}>{cat.name}</Text>
                </View>
                <Text style={styles.roiBadge}>{pct}%</Text>
              </View>
              <Text style={styles.mutedText}>
                Очекуван принос: {cat.expected_yield ?? 0}% • Износ: €{amount.toLocaleString()}
              </Text>
              <Slider
                style={{ width: '100%', height: 40, marginTop: 8 }}
                minimumValue={0}
                maximumValue={100}
                step={5}
                value={pct}
                minimumTrackTintColor={cat.color || '#10B981'}
                maximumTrackTintColor="#334155"
                thumbTintColor="#F8FAFC"
                onValueChange={(val) => setAllocations((prev) => ({ ...prev, [cat.id]: val }))}
              />
            </View>
          );
        })}

        <TouchableOpacity style={styles.primaryButton} onPress={handleSave} disabled={saving}>
          <Text style={styles.primaryButtonText}>{saving ? 'Се зачувува...' : 'Зачувај инвестициски план'}</Text>
        </TouchableOpacity>
      </ScrollView>
    </SafeAreaView>
  );
}

// ==========================================
// ТАБ 3: ПРОЕКТИ (КАТАЛОГ)
// ==========================================
function ProjectsScreen({ projects }: { projects: Project[] }) {
  return (
    <SafeAreaView style={styles.screen}>
      <ScrollView contentContainerStyle={styles.scrollContent}>
        <Text style={styles.headerTitle}>Проекти</Text>
        <Text style={[styles.mutedText, { marginBottom: 16 }]}>
          Сите верификувани објекти во портфолиото на REM INVEST.
        </Text>

        {projects.map((project) => {
          const target = Number(project.target_amount ?? 1) || 1;
          const raised = Number(project.raised_amount ?? 0);
          const progress = Math.min(100, Math.round((raised / target) * 100));
          return (
            <View key={project.id} style={styles.card}>
              <View style={styles.cardHeader}>
                <Text style={styles.categoryTag}>{project.category_name}</Text>
                <Text style={styles.statusTag}>{project.status}</Text>
              </View>
              <Text style={[styles.cardTitle, { fontSize: 18, marginTop: 6 }]}>{project.title}</Text>
              <View style={styles.locationRow}>
                <MapPin color="#94A3B8" size={14} />
                <Text style={styles.locationText}>{project.location}</Text>
              </View>

              <View style={styles.metricsGrid}>
                <View>
                  <Text style={styles.mutedText}>Очекуван ROI</Text>
                  <Text style={styles.metricValue}>{project.expected_roi ?? 0}%</Text>
                </View>
                <View>
                  <Text style={styles.mutedText}>Времетраење</Text>
                  <Text style={styles.metricValue}>{project.duration_months ?? 12} мес.</Text>
                </View>
                <View>
                  <Text style={styles.mutedText}>Цел</Text>
                  <Text style={styles.metricValue}>€{(target / 1000).toFixed(0)}k</Text>
                </View>
              </View>

              <View style={styles.progressBarBg}>
                <View style={[styles.progressBarFill, { width: `${progress}%` }]} />
              </View>
              <Text style={[styles.mutedText, { marginTop: 6 }]}>
                Финансирано: €{raised.toLocaleString()} ({progress}%)
              </Text>
            </View>
          );
        })}
      </ScrollView>
    </SafeAreaView>
  );
}

// ==========================================
// ТАБ 4: АНАЛИЗИ И ПРОЕКЦИИ
// ==========================================
function AnalyticsScreen({
  user,
  categories,
  allocations,
}: {
  user: UserProfile;
  categories: InvestmentCategory[];
  allocations: Record<number, number>;
}) {
  const totalInvested = Number(user?.total_invested ?? 0);
  const weightedYield = categories.reduce((sum, cat) => {
    const pct = Number(allocations[cat.id] ?? 0);
    return sum + (Number(cat.expected_yield ?? 0) * pct) / 100;
  }, 0);

  const year1 = Math.round(totalInvested * (1 + weightedYield / 100));
  const year3 = Math.round(totalInvested * Math.pow(1 + weightedYield / 100, 3));
  const year5 = Math.round(totalInvested * Math.pow(1 + weightedYield / 100, 5));

  return (
    <SafeAreaView style={styles.screen}>
      <ScrollView contentContainerStyle={styles.scrollContent}>
        <Text style={styles.headerTitle}>Анализи и Проекции</Text>
        <Text style={[styles.mutedText, { marginBottom: 16 }]}>
          Проекција базирана на вашиот тековен инвестициски план ({weightedYield.toFixed(1)}% просечен принос).
        </Text>

        <View style={styles.card}>
          <Text style={styles.cardTitle}>Проекција на раст (сложена камата)</Text>
          <View style={styles.projectionRow}>
            <Text style={styles.mutedText}>По 1 година</Text>
            <Text style={styles.projectionValue}>€{year1.toLocaleString()}</Text>
          </View>
          <View style={styles.projectionRow}>
            <Text style={styles.mutedText}>По 3 години</Text>
            <Text style={styles.projectionValue}>€{year3.toLocaleString()}</Text>
          </View>
          <View style={styles.projectionRow}>
            <Text style={styles.mutedText}>По 5 години</Text>
            <Text style={[styles.projectionValue, { color: '#10B981' }]}>€{year5.toLocaleString()}</Text>
          </View>
        </View>

        <View style={styles.card}>
          <Text style={[styles.cardTitle, { marginBottom: 12 }]}>Распределба по ризик и сектор</Text>
          {categories.map((cat) => {
            const pct = Number(allocations[cat.id] ?? 0);
            return (
              <View key={cat.id} style={{ marginBottom: 12 }}>
                <View style={styles.cardHeader}>
                  <Text style={{ color: '#F8FAFC', fontWeight: '600' }}>{cat.name}</Text>
                  <Text style={styles.mutedText}>
                    {pct}% (Ризик: {cat.risk_level})
                  </Text>
                </View>
                <View style={styles.progressBarBg}>
                  <View style={[styles.progressBarFill, { width: `${pct}%`, backgroundColor: cat.color || '#10B981' }]} />
                </View>
              </View>
            );
          })}
        </View>
      </ScrollView>
    </SafeAreaView>
  );
}

// ==========================================
// ТАБ 5: ПРОФИЛ И ПРИВАТНОСТ
// ==========================================
function ProfileScreen({
  user,
  setUser,
  isLiveMode,
  onLogout,
}: {
  user: UserProfile;
  setUser: React.Dispatch<React.SetStateAction<UserProfile>>;
  isLiveMode: boolean;
  onLogout: () => void;
}) {
  const togglePrivacy = async (val: boolean) => {
    setUser((prev) => ({ ...prev, is_public_profile: val }));
    try {
      await apiFetch('/profile/preferences', {
        method: 'PATCH',
        body: JSON.stringify({ is_anonymous: !val, is_public_profile: val }),
      });
    } catch {
      // Локално ажурирано
    }
  };

  const displayName = user?.name || 'Инвеститор';

  return (
    <SafeAreaView style={styles.screen}>
      <ScrollView contentContainerStyle={styles.scrollContent}>
        <Text style={styles.headerTitle}>Профил</Text>

        <View style={[styles.card, { marginTop: 16 }]}>
          <View style={{ flexDirection: 'row', alignItems: 'center', gap: 12 }}>
            <View style={styles.avatar}>
              <Text style={styles.avatarText}>{displayName.charAt(0).toUpperCase()}</Text>
            </View>
            <View>
              <Text style={styles.cardTitle}>{displayName}</Text>
              <Text style={styles.mutedText}>{user?.email || ''}</Text>
              <View style={{ flexDirection: 'row', alignItems: 'center', gap: 4, marginTop: 4 }}>
                <CheckCircle2 color="#10B981" size={14} />
                <Text style={{ color: '#10B981', fontSize: 12, fontWeight: '600' }}>
                  Код: {user?.investor_code || 'REM-2026-001'}
                </Text>
              </View>
            </View>
          </View>
        </View>

        <View style={styles.card}>
          <View style={styles.cardHeader}>
            <View style={{ flex: 1, paddingRight: 12 }}>
              <View style={{ flexDirection: 'row', alignItems: 'center', gap: 6 }}>
                <ShieldCheck color="#10B981" size={18} />
                <Text style={styles.cardTitle}>Јавен профил на инвеститор</Text>
              </View>
              <Text style={[styles.mutedText, { marginTop: 4 }]}>
                Дозволи другите инвеститори да го гледаат твојот ранг без финансиски детали.
              </Text>
            </View>
            <Switch
              value={Boolean(user?.is_public_profile)}
              onValueChange={togglePrivacy}
              trackColor={{ false: '#334155', true: '#059669' }}
              thumbColor="#F8FAFC"
            />
          </View>
        </View>

        <View style={styles.card}>
          <Text style={styles.cardTitle}>Статус на сервер</Text>
          <Text style={[styles.mutedText, { marginTop: 4 }]}>
            {isLiveMode
              ? `Поврзано со Laravel API (${API_BASE_URL})`
              : `Работи во Demo режим (чека API на ${API_BASE_URL})`}
          </Text>
        </View>

        <TouchableOpacity style={styles.logoutButton} onPress={onLogout}>
          <LogOut color="#EF4444" size={18} />
          <Text style={styles.logoutText}>Одјави се</Text>
        </TouchableOpacity>
      </ScrollView>
    </SafeAreaView>
  );
}

// ==========================================
// СТИЛОВИ (DARK FINTECH ТЕМА)
// ==========================================
const styles = StyleSheet.create({
  appOuter: { flex: 1, backgroundColor: '#020617', alignItems: 'center' },
  appInner: { flex: 1, width: '100%' },
  webAppContainer: { maxWidth: 520, borderLeftWidth: 1, borderRightWidth: 1, borderColor: '#1E293B' },
  webFrame: { maxWidth: 460, width: '100%', alignSelf: 'center' },
  screen: { flex: 1, backgroundColor: '#020617' },
  scrollContent: { padding: 20, paddingBottom: 40 },
  loginContainer: { flex: 1, backgroundColor: '#020617', justifyContent: 'center', padding: 24 },
  loginCard: { backgroundColor: '#0F172A', borderRadius: 20, padding: 24, borderWidth: 1, borderColor: '#1E293B' },
  brandBadge: { flexDirection: 'row', alignItems: 'center', gap: 10, marginBottom: 20 },
  brandName: { color: '#F8FAFC', fontSize: 20, fontWeight: '800', letterSpacing: 1 },
  loginTitle: { color: '#F8FAFC', fontSize: 24, fontWeight: '700', marginBottom: 8 },
  loginSubtitle: { color: '#94A3B8', fontSize: 14, lineHeight: 20, marginBottom: 24 },
  inputLabel: { color: '#CBD5E1', fontSize: 13, fontWeight: '600', marginBottom: 6 },
  input: {
    backgroundColor: '#1E293B',
    color: '#F8FAFC',
    borderRadius: 12,
    padding: 14,
    fontSize: 15,
    marginBottom: 16,
    borderWidth: 1,
    borderColor: '#334155',
  },
  primaryButton: {
    backgroundColor: '#10B981',
    borderRadius: 12,
    padding: 16,
    alignItems: 'center',
    marginTop: 8,
  },
  primaryButtonText: { color: '#020617', fontSize: 16, fontWeight: '700' },
  headerRow: { flexDirection: 'row', justifyContent: 'space-between', alignItems: 'center', marginBottom: 20 },
  greeting: { color: '#94A3B8', fontSize: 14 },
  headerTitle: { color: '#F8FAFC', fontSize: 24, fontWeight: '700' },
  statusPill: { flexDirection: 'row', alignItems: 'center', gap: 6, paddingHorizontal: 10, paddingVertical: 6, borderRadius: 20 },
  statusDot: { width: 8, height: 8, borderRadius: 4 },
  statusText: { color: '#E2E8F0', fontSize: 12, fontWeight: '600' },
  heroCard: {
    backgroundColor: '#0F172A',
    borderRadius: 20,
    padding: 22,
    borderWidth: 1,
    borderColor: '#1E293B',
    marginBottom: 24,
  },
  heroLabel: { color: '#94A3B8', fontSize: 14, marginBottom: 6 },
  heroAmount: { color: '#F8FAFC', fontSize: 34, fontWeight: '800', marginBottom: 14 },
  heroStatsRow: { flexDirection: 'row', gap: 16 },
  heroStat: { flexDirection: 'row', alignItems: 'center', gap: 6, backgroundColor: '#064E3B', paddingHorizontal: 10, paddingVertical: 6, borderRadius: 10 },
  heroStatText: { color: '#6EE7B7', fontSize: 13, fontWeight: '600' },
  sectionTitle: { color: '#F8FAFC', fontSize: 18, fontWeight: '700', marginBottom: 12 },
  card: {
    backgroundColor: '#0F172A',
    borderRadius: 16,
    padding: 16,
    borderWidth: 1,
    borderColor: '#1E293B',
    marginBottom: 14,
  },
  cardHeader: { flexDirection: 'row', justifyContent: 'space-between', alignItems: 'center' },
  cardTitle: { color: '#F8FAFC', fontSize: 16, fontWeight: '700' },
  roiBadge: { color: '#10B981', backgroundColor: '#064E3B', paddingHorizontal: 8, paddingVertical: 4, borderRadius: 8, fontSize: 12, fontWeight: '700' },
  locationRow: { flexDirection: 'row', alignItems: 'center', gap: 4, marginTop: 6, marginBottom: 12 },
  locationText: { color: '#94A3B8', fontSize: 13 },
  progressBarBg: { height: 8, backgroundColor: '#1E293B', borderRadius: 4, overflow: 'hidden' },
  progressBarFill: { height: '100%', backgroundColor: '#10B981', borderRadius: 4 },
  cardFooter: { flexDirection: 'row', justifyContent: 'space-between', marginTop: 8 },
  mutedText: { color: '#94A3B8', fontSize: 13 },
  categoryTag: { color: '#38BDF8', fontSize: 12, fontWeight: '600' },
  statusTag: { color: '#FBBF24', fontSize: 12, fontWeight: '600' },
  metricsGrid: { flexDirection: 'row', justifyContent: 'space-between', marginVertical: 14, paddingVertical: 10, borderTopWidth: 1, borderBottomWidth: 1, borderColor: '#1E293B' },
  metricValue: { color: '#F8FAFC', fontSize: 16, fontWeight: '700', marginTop: 2 },
  projectionRow: { flexDirection: 'row', justifyContent: 'space-between', paddingVertical: 12, borderBottomWidth: 1, borderBottomColor: '#1E293B' },
  projectionValue: { color: '#F8FAFC', fontSize: 17, fontWeight: '700' },
  avatar: { width: 52, height: 52, borderRadius: 26, backgroundColor: '#10B981', alignItems: 'center', justifyContent: 'center' },
  avatarText: { color: '#020617', fontSize: 22, fontWeight: '800' },
  logoutButton: { flexDirection: 'row', alignItems: 'center', justifyContent: 'center', gap: 8, padding: 16, borderRadius: 12, borderWidth: 1, borderColor: '#7F1D1D', marginTop: 8 },
  logoutText: { color: '#EF4444', fontSize: 15, fontWeight: '700' },
});