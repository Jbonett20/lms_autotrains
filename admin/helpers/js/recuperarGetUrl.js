export const param = param => {
  const querystring = window.location.search
  const params = new URLSearchParams(querystring)
  return params.get(param)
}
