import apiClient from "@/services/apiClient";

export async function ajax(url,params) {

  const response = await apiClient.get("/" + url, {
    params: params, // Use `params` for query strings
  });
  return {
    data: response.data,
  };
}
