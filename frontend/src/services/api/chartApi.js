import axios from 'axios';

class ChartApi {
  constructor() {
    this.baseURL = import.meta.env.VITE_API_URL || 'http://localhost:8000';
    this.timeout = 30000;
    this.client = axios.create({
      baseURL: this.baseURL,
      timeout: this.timeout,
    });
  }

  async getChartData(symbol, resolution, from, to) {
    try {
      const response = await this.client.get('/api/chart', {
        params: {
          symbol,
          resolution,
          from,
          to,
        },
      });
      return response.data;
    } catch (error) {
      console.error('Error fetching chart data:', error);
      throw error;
    }
  }
}

export default new ChartApi();
