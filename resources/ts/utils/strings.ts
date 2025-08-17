export function getInitials(names: string[]): string {
  return names.map((name) => name.charAt(0).toUpperCase()).join('')
}
