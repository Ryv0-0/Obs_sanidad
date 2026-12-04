document.addEventListener('DOMContentLoaded', () => {
  const topbar = document.querySelector('.topbar, .app-topbar, .dashboard-topbar');
  if (topbar) {
    const userArea = topbar.querySelector('.user-area');
    if (userArea && !userArea.dataset.enhanced) {
      userArea.dataset.enhanced = 'true';
      const logout = userArea.querySelector('.logout-link, a[href*="logout"]');
      const role = userArea.querySelector('.role-pill');
      const name = Array.from(userArea.children).find((child) =>
        child.tagName === 'SPAN' && !child.classList.contains('role-pill')
      );
      const displayName = name ? name.textContent.trim() : 'Usuario';
      const initials = displayName
        .split(/\s+/)
        .filter(Boolean)
        .slice(0, 2)
        .map((part) => part.charAt(0).toUpperCase())
        .join('');
      const profile = document.createElement('div');
      profile.className = 'user-profile';
      const avatar = document.createElement('span');
      avatar.className = 'user-avatar';
      avatar.setAttribute('aria-hidden', 'true');
      avatar.textContent = initials;
      const identity = document.createElement('span');
      identity.className = 'user-identity';
      const nameLabel = document.createElement('strong');
      nameLabel.className = 'user-name';
      nameLabel.textContent = displayName;
      identity.appendChild(nameLabel);
      if (role) identity.appendChild(role);
      profile.append(avatar, identity);
      userArea.replaceChildren(profile);
      if (logout) userArea.appendChild(logout);
    }

    if (!topbar.querySelector('.connection-status')) {
      const status = document.createElement('div');
      status.className = 'connection-status';
      status.setAttribute('role', 'status');
      status.setAttribute('aria-live', 'polite');
      const icon = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
      icon.setAttribute('viewBox', '0 0 24 24');
      icon.setAttribute('aria-hidden', 'true');
      const path = document.createElementNS('http://www.w3.org/2000/svg', 'path');
      path.setAttribute('d', 'M5 9.5a11 11 0 0 1 14 0M8 12.5a6.5 6.5 0 0 1 8 0M11 15.5a2 2 0 0 1 2 0M12 19h.01');
      icon.appendChild(path);
      const label = document.createElement('span');
      status.append(icon, label);
      const userArea = topbar.querySelector('.user-area');
      if (userArea) topbar.insertBefore(status, userArea);
      else topbar.appendChild(status);

      const updateConnection = () => {
        const online = navigator.onLine;
        status.classList.toggle('is-online', online);
        status.classList.toggle('is-offline', !online);
        label.textContent = online ? 'Con internet' : 'Sin internet';
        status.setAttribute('aria-label', online ? 'Con conexión a internet' : 'Sin conexión a internet');
      };
      window.addEventListener('online', updateConnection);
      window.addEventListener('offline', updateConnection);
      updateConnection();
    }
  }

  const toggle = document.getElementById('togglePassword');
  const password = document.getElementById('password');
  if (toggle && password) {
    toggle.addEventListener('click', () => {
      const show = password.type === 'password';
      password.type = show ? 'text' : 'password';
      toggle.setAttribute('aria-pressed', String(show));
      toggle.setAttribute('aria-label', show ? 'Ocultar contraseña' : 'Mostrar contraseña');
      toggle.classList.toggle('is-visible', show);
    });
  }
});
