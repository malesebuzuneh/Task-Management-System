'use client';

import { useEffect, useState } from 'react';
import api from '@/lib/api';
import { BarChart, Bar, XAxis, YAxis, CartesianGrid, Tooltip, Legend, ResponsiveContainer } from 'recharts';

export default function ReportsPage() {
  const [stats, setStats] = useState<any>(null);
  const [productivity, setProductivity] = useState<any[]>([]);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    fetchReports();
  }, []);

  const fetchReports = async () => {
    try {
      const [statsRes, prodRes] = await Promise.all([
        api.get('/reports/task-statistics'),
        api.get('/reports/user-productivity'),
      ]);
      setStats(statsRes.data);
      setProductivity(prodRes.data);
    } catch (error) {
      console.error('Failed to fetch reports:', error);
    } finally {
      setLoading(false);
    }
  };

  if (loading) return <div>Loading reports...</div>;

  const chartData = stats?.by_priority?.map((item: any) => ({
    name: item.priority,
    count: item.count,
  })) || [];

  return (
    <div>
      <h1 className="text-3xl font-bold mb-6">Reports & Analytics</h1>

      <div className="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div className="bg-white p-6 rounded-lg shadow">
          <h3 className="text-gray-500 text-sm font-medium">Total Tasks</h3>
          <p className="text-3xl font-bold">{stats?.total || 0}</p>
        </div>
        <div className="bg-white p-6 rounded-lg shadow">
          <h3 className="text-gray-500 text-sm font-medium">Completed</h3>
          <p className="text-3xl font-bold text-green-600">{stats?.completed || 0}</p>
        </div>
        <div className="bg-white p-6 rounded-lg shadow">
          <h3 className="text-gray-500 text-sm font-medium">Overdue</h3>
          <p className="text-3xl font-bold text-red-600">{stats?.overdue || 0}</p>
        </div>
      </div>

      <div className="bg-white p-6 rounded-lg shadow mb-8">
        <h2 className="text-xl font-bold mb-4">Tasks by Priority</h2>
        <ResponsiveContainer width="100%" height={300}>
          <BarChart data={chartData}>
            <CartesianGrid strokeDasharray="3 3" />
            <XAxis dataKey="name" />
            <YAxis />
            <Tooltip />
            <Legend />
            <Bar dataKey="count" fill="#3b82f6" />
          </BarChart>
        </ResponsiveContainer>
      </div>

      <div className="bg-white p-6 rounded-lg shadow">
        <h2 className="text-xl font-bold mb-4">User Productivity</h2>
        <table className="w-full">
          <thead>
            <tr className="border-b">
              <th className="text-left py-2">User</th>
              <th className="text-right py-2">Total Tasks</th>
              <th className="text-right py-2">Completed</th>
              <th className="text-right py-2">Completion Rate</th>
            </tr>
          </thead>
          <tbody>
            {productivity.map((user: any) => (
              <tr key={user.id} className="border-b">
                <td className="py-2">{user.name}</td>
                <td className="text-right">{user.tasks_count}</td>
                <td className="text-right">{user.completed_tasks}</td>
                <td className="text-right">
                  {user.tasks_count > 0
                    ? Math.round((user.completed_tasks / user.tasks_count) * 100)
                    : 0}%
                </td>
              </tr>
            ))}
          </tbody>
        </table>
      </div>
    </div>
  );
}
